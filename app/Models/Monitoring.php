<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Monitoring extends Model
{
    protected $table = 'monitoring';

    protected $fillable = [
        'responden_id','dosen_id','timestamp',
        'angle','voltage','weights','temperature'
    ];

    protected $casts = [
        'timestamp' => 'datetime:Y-m-d H:i:s.v',
    ];

    public function responden() {
        return $this->belongsTo(Responden::class);
    }
    // protected function getTimestampAttribute($value)
    // {
    //     return Carbon::parse($value)->format('Y-m-d H:i:s.v');
    // }
}
