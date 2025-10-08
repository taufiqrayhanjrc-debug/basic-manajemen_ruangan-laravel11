<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomsTableSeeder extends Seeder
{
    public function run()
    {
        $rooms = [
            ['name' => 'RUANG MAWAR', 'location' => 'UPA TIK', 'capacity' => 10, 'status' => 'available'],
            ['name' => 'RUANG TERATAI', 'location' => 'UPA TIK', 'capacity' => 10, 'status' => 'available'],
            ['name' => 'RUANG MELATI', 'location' => 'UPA TIK', 'capacity' => 10, 'status' => 'available'],
            ['name' => 'RUANG DAHLIA', 'location' => 'UPA TIK', 'capacity' => 10, 'status' => 'available'],
            ['name' => 'RUANG ANGGREK', 'location' => 'UPA TIK', 'capacity' => 10, 'status' => 'available'],
            ['name' => 'RUANG ASOKA', 'location' => 'UPA TIK', 'capacity' => 10, 'status' => 'available'],
            ['name' => 'RUANG KEMUNING', 'location' => 'UPA TIK', 'capacity' => 10, 'status' => 'available'],
            ['name' => 'RUANG SEROJA', 'location' => 'UPA TIK', 'capacity' => 10, 'status' => 'available'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}