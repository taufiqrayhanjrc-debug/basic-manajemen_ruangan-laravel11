<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Room;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('room')->paginate(10);
        return view('admin.schedules.index', compact('schedules'))->with('title', 'Daftar Jadwal');
    }

    public function create()
    {
        $rooms = Room::all();
        return view('admin.schedules.create', compact('rooms'))->with('title', 'Tambah Jadwal');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date',
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'name' => 'required|string|max:255',
            'status' => 'required|in:pending,used,cancelled',
        ]);
        
        // Cek bentrok jadwal (room, tanggal dan waktu tumpang tindih)
        $conflict = Schedule::where('room_id', $validated['room_id'])
            ->where('date', $validated['date'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereRaw('? BETWEEN start_time AND end_time', [$validated['start_time']])
                    ->orWhereRaw('? BETWEEN start_time AND end_time', [$validated['end_time']]);
            })
            ->exists();

        if ($conflict) {
            return redirect()->back()->withErrors(['msg' => 'Ruangan sudah dipesan pada waktu tersebut.'])->withInput();
        }
        
        Schedule::create($validated);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dibuat.');
    }


    private function formatTime($time)
    {
        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            return $time . ':00';
        }
        return $time;
    }

    public function edit(Schedule $schedule)
    {
        $rooms = Room::all();
        return view('admin.schedules.edit', compact('schedule', 'rooms'))->with('title', 'Edit Jadwal');
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date',
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'name' => 'required|string|max:255',
            'status' => 'required|in:pending,used,cancelled',
        ]);

        $requestData = $request->all();
        $requestData['start_time'] = $this->formatTime($requestData['start_time']);
        $requestData['end_time'] = $this->formatTime($requestData['end_time']);

        $conflict = Schedule::where('room_id', $requestData['room_id'])
            ->where('date', $requestData['date'])
            ->where('id', '!=', $schedule->id)
            ->where(function ($query) use ($requestData) {
                $query->whereBetween('start_time', [$requestData['start_time'], $requestData['end_time']])
                    ->orWhereBetween('end_time', [$requestData['start_time'], $requestData['end_time']])
                    ->orWhereRaw('? BETWEEN start_time AND end_time', [$requestData['start_time']])
                    ->orWhereRaw('? BETWEEN start_time AND end_time', [$requestData['end_time']]);
            })->exists();

        if ($conflict) {
            return redirect()->back()->withErrors(['msg' => 'Jadwal bentrok dengan pemesanan lain.'])->withInput();
        }

        $schedule->update($requestData);
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}

