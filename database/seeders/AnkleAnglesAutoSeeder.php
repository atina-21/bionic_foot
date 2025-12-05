<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Responden;
use App\Models\AnkleAngle;
use Carbon\Carbon;

class AnkleAnglesAutoSeeder extends Seeder
{
    public function run()
    {
        $respondenList = Responden::all();

        foreach ($respondenList as $responden) {

            // jumlah sample per responden
            $count = rand(15, 30);

            // base timestamp contoh
            $time = Carbon::parse('2025-10-17 02:21:50');

            for ($i = 0; $i < $count; $i++) {

                AnkleAngle::create([
                    'responden_id' => $responden->id,
                    'dosen_id' => $responden->dosen_id,

                    'timestamp' => $time->copy()->addSeconds($i),

                    // data random tapi mirip dengan pola asli
                    'angle' => $this->randFloat(40, 180),

                    'heel_x' => rand(350, 620),
                    'heel_y' => rand(80, 310),

                    'ankle_x' => rand(300, 520),
                    'ankle_y' => rand(140, 390),

                    'toe_x' => rand(250, 560),
                    'toe_y' => rand(60, 450),
                ]);
            }
        }
    }

    // helper
    private function randFloat($min, $max)
    {
        return $min + lcg_value() * ($max - $min);
    }
}
