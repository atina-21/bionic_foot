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
        return $this->hasMany(Monitoring::class);
    }

    public function sensorData()
    {
        return $this->hasMany(Monitoring::class, 'responden_id');
    }
}
