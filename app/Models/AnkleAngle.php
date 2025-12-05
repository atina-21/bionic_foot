<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnkleAngle extends Model
{
    protected $table = 'ankle_angles_auto';

    protected $fillable = [
        'responden_id','dosen_id','timestamp',
        'angle','heel_x','heel_y','ankle_x','ankle_y','toe_x','toe_y',
    ];
    
    protected $casts = [
        'timestamp' => 'datetime',
    ];

    public function responden() {
        return $this->belongsTo(Responden::class);
    }
}
