<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Responden;
use App\Models\Monitoring;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $totalDosen = User::where('role', 'dosen')->count();
        $totalResponden = Responden::count();
        $totalMonitoring = Monitoring::count();

        $dosenList = User::where('role', 'dosen')->get();

        return view('superadmin.dashboard', compact(
            'totalDosen', 'totalResponden', 'totalMonitoring', 'dosenList'
        ));
    }
    public function getResponden($dosenId)
    {
        $responden = Responden::where('dosen_id', $dosenId)->get();

        return response()->json($responden);
    }
    public function getMonitoring($respondenId)
    {
        $records = Monitoring::where('responden_id', $respondenId)
            ->orderBy('timestamp', 'asc')
            ->get();

        $responden = Responden::with('dosen')->find($respondenId);

        return response()->json([
            'responden' => [
                'id' => $responden->id,
                'nama' => $responden->nama,
                'bb' => $responden->berat_badan,
                'tinggi' => $responden->tinggi_badan,
                'no_rm' => $responden->no_rekam_medik,
                'dosen' => $responden->dosen->name,
                'instansi' => $responden->dosen->instansi,
            ],
            // 'labels' => $records->pluck('timestamp'),
            'labels' => $records->pluck('timestamp')->map(fn($t) => $t?->format('Y-m-d H:i:s.v')),
            'datasets' => [
                'Angle' => $records->pluck('angle'),
                'Voltage' => $records->pluck('voltage'),
                'Weights' => $records->pluck('weights'),
                'Temperature' => $records->pluck('temperature'),
            ]
        ]);
    }
    public function getMonitoringByDosen($dosenId)
    {
        $records = Monitoring::whereHas('responden', function($q) use ($dosenId) {
                $q->where('dosen_id', $dosenId);
            })
            ->with(['responden.dosen'])
            ->orderBy('timestamp', 'desc')
            ->get();

        return response()->json($records);
    }
    public function getMonitoringFiltered(Request $req)
    {
        $q = Monitoring::query()->with(['responden.dosen']);

        // Filter dosen
        if ($req->dosen_id) {
            $q->whereHas('responden', function($r) use ($req) {
                $r->where('dosen_id', $req->dosen_id);
            });
        }

        // Filter responden
        if ($req->responden_id) {
            $q->where('responden_id', $req->responden_id);
        }

        // Filter tanggal
        if ($req->start_date) {
            $q->whereDate('timestamp', '>=', $req->start_date);
        }

        if ($req->end_date) {
            $q->whereDate('timestamp', '<=', $req->end_date);
        }

        // Pagination
        $data = $q->orderBy('timestamp', 'desc')->paginate(10);

        return response()->json([
            'data' => $data->items(),
            'pagination' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'total' => $data->total(),
            ]
        ]);
    }
    public function monitoring()
    {
        $dosenList = User::where('role', 'dosen')->get();
        $monitorings = Monitoring::with(['responden.dosen'])->orderBy('timestamp', 'desc')->get();

        return view('superadmin.monitoring', compact('dosenList', 'monitorings'));
    }
    public function getMonitoringChunk(Request $req)
    {
        $limit = $req->limit ?? 50;

        $q = Monitoring::where('responden_id', $req->responden_id);

        // load older data
        if ($req->older_than) {
            $q->where('timestamp', '<', $req->older_than)
            ->orderBy('timestamp', 'desc');
        }
        // load newer data
        else if ($req->newer_than) {
            $q->where('timestamp', '>', $req->newer_than)
            ->orderBy('timestamp', 'asc');
        }
        // first load
        else {
            $q->orderBy('timestamp', 'desc');
        }

        $records = $q->limit($limit)->get();

        return response()->json([
            'labels' => $records->pluck('timestamp')->map(fn($t) => $t?->format('Y-m-d H:i:s.v')),
            'datasets' => [
                'Angle' => $records->pluck('angle'),
                'Voltage' => $records->pluck('voltage'),
                'Weights' => $records->pluck('weights'),
                'Temperature' => $records->pluck('temperature'),
            ]
        ]);
    }
}