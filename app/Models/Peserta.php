<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'peserta';

    protected $fillable = [
        'nama_peserta',
        'no_hp',
        'event_id',
        'nomor_peserta',
        'status_checkin'
    ];

    protected $casts = [
        'status_checkin' => 'boolean'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}