<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Responden;
use App\Models\AnkleAngle;
use App\Models\Monitoring;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SuperAdminController extends Controller
{
    // public function dashboard()
    // {
    //     $dosen = User::where('role','dosen')->count();
    //     $responden = Responden::count();
    //     return view('superadmin.dashboard', compact('dosen','responden'));
    // }

    public function dashboard()
    {
        $totalDosen = User::where('role', 'dosen')->count();
        $totalResponden = Responden::count();
        $totalMonitoring = AnkleAngle::count();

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
        $records = AnkleAngle::where('responden_id', $respondenId)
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
            'labels' => $records->pluck('timestamp'),
            'datasets' => [
                'Angle' => $records->pluck('angle'),
                'Heel X' => $records->pluck('heel_x'),
                'Heel Y' => $records->pluck('heel_y'),
                'Ankle X' => $records->pluck('ankle_x'),
                'Ankle Y' => $records->pluck('ankle_y'),
                'Toe X' => $records->pluck('toe_x'),
                'Toe Y' => $records->pluck('toe_y'),
            ]
        ]);
    }

    public function monitoring()
    {
        $dosenList = User::where('role', 'dosen')->get();
        $monitorings = AnkleAngle::with(['responden.dosen'])->orderBy('timestamp', 'desc')->get();

        return view('superadmin.monitoring', compact('dosenList', 'monitorings'));
    }
}