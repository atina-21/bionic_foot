<?php

namespace App\Http\Controllers;

use App\Models\AnkleAngle;
use App\Models\Responden;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DosenController extends Controller
{
    // public function dashboard()
    // {
    //     $responden = Responden::where('dosen_id', Auth::id())->get();

    //     return view('dosen.dashboard', [
    //         'respondenList' => $responden,
    //     ]);
    // }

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
        $monitorings = AnkleAngle::whereHas('responden', function($q) use ($dosenId) {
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

        $sensorData = AnkleAngle::where('responden_id', $id)
            ->orderBy('timestamp', 'asc')
            ->get([
                'timestamp','angle','heel_x','heel_y','ankle_x','ankle_y','toe_x','toe_y'
            ]);

        return response()->json([
            'timestamps' => $sensorData->pluck('timestamp')->map(fn($t) => $t->format('Y-m-d H:i:s')),
            'angle'      => $sensorData->pluck('angle'),
            'heel_x'     => $sensorData->pluck('heel_x'),
            'heel_y'     => $sensorData->pluck('heel_y'),
            'ankle_x'    => $sensorData->pluck('ankle_x'),
            'ankle_y'    => $sensorData->pluck('ankle_y'),
            'toe_x'      => $sensorData->pluck('toe_x'),
            'toe_y'      => $sensorData->pluck('toe_y'),
        ]);
    }

    public function monitoring()
    {
        $monitorings = AnkleAngle::whereHas('responden', function($q) {
                $q->where('dosen_id', Auth::id());
            })
            ->with('responden')
            ->orderBy('timestamp', 'desc')
            ->get();

        return view('dosen.monitoring', compact('monitorings'));
    }
}
