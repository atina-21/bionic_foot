<?php

namespace App\Http\Controllers;

use App\Models\Monitoring;
use App\Models\Responden;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DosenController extends Controller
{
    public function dashboard()
    {
        $dosenId = Auth::id();

        // All time responden count
        $myRespondenCount = Responden::where('dosen_id', $dosenId)->count();

        // Today responden count
        $todayRespondenCount = Responden::where('dosen_id', $dosenId)
            ->whereDate('created_at', now()->toDateString())
            ->count();

        // List responden untuk select chart
        $respondenList = Responden::where('dosen_id', $dosenId)->get();

        // Monitoring ringkas
        $monitorings = Monitoring::whereHas('responden', function($q) use ($dosenId) {
                $q->where('dosen_id', $dosenId);
            })
            ->with('responden')
            ->orderBy('timestamp', 'desc')
            ->limit(20)
            ->get();

        return view('dosen.dashboard', compact(
            'respondenList',
            'monitorings',
            'myRespondenCount',
            'todayRespondenCount'
        ));
    }
    public function getChartData($id)
    {
        $responden = Responden::where('id', $id)
            ->where('dosen_id', Auth::id())
            ->firstOrFail();

        $sensorData = Monitoring::where('responden_id', $id)
            ->orderBy('timestamp', 'asc')
            ->get(['timestamp','angle','voltage','weights','temperature']);

        return response()->json([
            // 'timestamps' => $sensorData->pluck('timestamp')->map(fn($t) => $t->format('Y-m-d H:i:s.v')),
            'timestamps' => $sensorData->pluck('timestamp')->map(fn($t) => $t?->format('Y-m-d H:i:s.v')),
            'angle'      => $sensorData->pluck('angle'),
            'voltage'    => $sensorData->pluck('voltage'),
            'weights'    => $sensorData->pluck('weights'),
            'temperature'=> $sensorData->pluck('temperature'),
        ]);
    }
    public function monitoring()
    {
        $monitorings = Monitoring::whereHas('responden', function($q) {
                $q->where('dosen_id', Auth::id());
            })
            ->with('responden')
            ->orderBy('timestamp', 'desc')
            ->get();

        return view('dosen.monitoring', compact('monitorings'));
    }
}
