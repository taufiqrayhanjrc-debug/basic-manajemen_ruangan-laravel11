<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Room;

class PemesananController extends Controller
{

    public function index()
{
    // Ambil data pemesanan jika ingin menampilkan daftar
    // Contoh mengambil data dan kirim ke view pemesanan.index
    $pemesanans = Pemesanan::with('room')->orderBy('date', 'desc')->get();
    return view('pemesanan.index', compact('pemesanans'))->with('title', 'Daftar Pemesanan');
}

    // Menampilkan form pemesanan (langsung di /pemesanan)
public function create()
{
    $rooms = Room::all();
    $departments = ['HR', 'Finance', 'IT', 'Marketing']; // bisa ambil dari DB jika ada tabel departemen
    return view('pemesanan.create', compact('rooms', 'departments'))->with('title', 'Form Pemesanan Ruangan');
}



    // Proses simpan data pemesanan
    public function store(Request $request)
{
    $validated = $request->validate([
        'room_id' => 'required|exists:rooms,id',
        'start_time' => 'required|date',
        'end_time' => 'required|date|after:start_time',
        'status' => 'required|in:used,pending,cancelled',
        // tambahkan validasi sesuai kebutuhan
    ]);
    
        Pemesanan::create([
            'room_id' => $validated['room_id'],
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'name' => $validated['name'],
            'department' => $validated['department'],
            'purpose' => $validated['purpose'],
            'participants' => $validated['participant_count'] ?? null,
            'equipment' => $validated['additional_equipment'] ?? null,
            
        ]);
        

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }
}
