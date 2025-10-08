<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Announcement;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $totalRooms = Room::count();
        $roomsUsedToday = Schedule::where('date', Carbon::today()->toDateString())
            ->distinct('room_id')->count('room_id');
        $totalSchedulesWeek = Schedule::whereBetween('date', [Carbon::now()->startOfWeek()->toDateString(), Carbon::now()->endOfWeek()->toDateString()])->count();
        $pendingSchedulesWeek = Schedule::whereBetween('date', [Carbon::now()->startOfWeek()->toDateString(), Carbon::now()->endOfWeek()->toDateString()])
            ->where('status', 'pending')->count();

        // Data daftar ruangan
        $rooms = Room::all();

        // Data jadwal hari ini (pastikan toDateString dipakai)
        $today = Carbon::today()->toDateString();
        $schedulesToday = Schedule::with('room')
            ->where('date', $today)
            ->orderBy('start_time')
            ->get();

        // Data pengumuman
        $announcements = Announcement::latest()->limit(5)->get();

        // Data grafik mingguan (jumlah pemakaian berdasarkan hari)
        $weeklyUsage = [];
        for ($i = 0; $i < 7; $i++) {
            $day = Carbon::now()->startOfWeek()->addDays($i)->toDateString();
            $count = Schedule::whereDate('date', $day)->count();
            $weeklyUsage[] = ['date' => Carbon::parse($day)->format('D'), 'count' => $count];
        }

        return view('dashboard', compact(
            'totalRooms',
            'roomsUsedToday',
            'totalSchedulesWeek',
            'pendingSchedulesWeek',
            'rooms',
            'schedulesToday',
            'announcements',
            'weeklyUsage'
        ))->with('title', 'Dashboard');
    }
}
