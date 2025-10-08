<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'room_id', 'date', 'start_time', 'end_time', 'name', 'status',
    ];

    /**
     * Cast 'date' column sebagai objek tanggal Carbon otomatis.
     */
    protected $casts = [
        'date' => 'date', // Bisa juga pakai 'datetime' jika ingin waktu lengkap
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
