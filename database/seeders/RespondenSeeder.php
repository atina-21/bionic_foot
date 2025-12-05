<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Responden;

class RespondenSeeder extends Seeder
{
    public function run()
    {
        // Ambil semua user yang rolenya dosen
        $dosenList = User::where('role', 'dosen')->get();

        foreach ($dosenList as $dosen) {

            // Buat 3 responden per dosen
            for ($i = 1; $i <= 3; $i++) {
                Responden::create([
                    'dosen_id' => $dosen->id,
                    'nama' => "Responden {$i} - {$dosen->name}",
                    'berat_badan' => rand(45, 90),
                    'tinggi_badan' => rand(150, 185),
                    'alamat' => "Alamat Responden {$i}",
                    'no_rekam_medik' => 'RM-' . $dosen->id . '-' . $i
                ]);
            }
        }
    }
}
