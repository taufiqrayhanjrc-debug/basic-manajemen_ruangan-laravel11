<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id', 
        'date', 
        'start_time', 
        'end_time', 
        'name', 
        'department', 
        'purpose', 
        'participant_count', 
        'additional_equipment'
    ];
}
