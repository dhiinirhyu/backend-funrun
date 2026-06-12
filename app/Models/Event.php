<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Peserta;

class Event extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'nama_event',
        'lokasi',
        'tanggal_event',
        'nomor_awal',
        'nomor_akhir',
        'deskripsi'
    ];

    /**
     * Relasi Event -> Peserta
     */
    public function peserta()
    {
        return $this->hasMany(Peserta::class);
    }

    /**
     * Relasi Event -> User
     * (Admin dan Admin View yang ditugaskan ke event)
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}