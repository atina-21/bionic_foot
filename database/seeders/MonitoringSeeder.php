<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Responden;
use App\Models\Monitoring;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MonitoringSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil FK
        $responden = DB::table('responden')->first();
        $dosen = DB::table('users')->where('role', 'dosen')->first();

        if (!$responden || !$dosen) {
            echo "❌ Seeder gagal: butuh minimal 1 responden & 1 dosen.\n";
            return;
        }

        $baseTime = Carbon::parse('2025-11-19 16:58:34.000');

        $rows = [];

        for ($i = 1; $i <= 200; $i++) {

            // Pola menyerupai alat desktop
            $angle = fake()->randomFloat(2, -15, 15);
            $voltage = 10.93; // konstan di data asli
            $weights = fake()->numberBetween(15000, 24000);
            $temperature = fake()->randomFloat(2, 33.30, 33.50);

            $timestamp = $baseTime->copy()->addMilliseconds($i * 110);

            $rows[] = [
                'responden_id' => $responden->id,
                'dosen_id' => $dosen->id,

                'angle' => $angle,
                'voltage' => $voltage,
                'weights' => $weights,
                'temperature' => $temperature,

                'timestamp' => $timestamp,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('monitoring')->insert($rows);

        echo "✅ MonitoringSeeder berhasil: 200 data dimasukkan.\n";
    }
}