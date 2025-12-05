<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Responden extends Model
{
    protected $table = 'responden';
    protected $fillable = [
        'dosen_id','nama','berat_badan','tinggi_badan',
        'alamat','no_rekam_medik'
    ];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function monitoring()
    {
        return $this->hasMany(AnkleAngle::class);
    }

    public function sensorData()
    {
        return $this->hasMany(AnkleAngle::class, 'responden_id');
    }
}
