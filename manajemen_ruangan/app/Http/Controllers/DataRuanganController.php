<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;


class DataRuanganController extends Controller

{

    
    public function index()
    {
        $rooms = Room::all();
        return view('dataruangan.index', compact('rooms'))->with('title', 'Daftar Ruangan');
    }

    public function create()
    {
        return view('dataruangan.create')->with('title', 'Tambah Ruangan');
    }

    public function store(Request $request)
{
    // Validasi input dari form tambah ruangan
    $validated = $request->validate([
        
        'name' => 'required|string|max:255', // nama ruangan wajib, string max 255 karakter
        'location' => 'required|string|max:255', // lokasi wajib, string max 255 karakter
        'capacity' => 'required|integer|min:1', // kapasitas wajib, integer, min 1
        'status' => 'required|in:digunakan,tidak digunakan', // status wajib, hanya boleh 'digunakan' atau 'tidak digunakan'
    ]);

    // Simpan data ruangan ke database
    Room::create($validated);

    // Redirect ke halaman daftar ruangan dengan pesan sukses
    return redirect()->route('dataruangan.index')->with('success', 'Ruangan berhasil ditambah.');
}


    public function edit(Room $ruangan)
    {
        return view('dataruangan.edit', compact('ruangan'))->with('title', 'Edit Ruangan');
    }

    public function update(Request $request, Room $ruangan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:digunakan,tidak digunakan',
        ]);

        $ruangan->update($validated);

        return redirect()->route('dataruangan.index')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Room $ruangan)
    {
        $ruangan->delete();

        return redirect()->route('dataruangan.index')->with('success', 'Ruangan berhasil dihapus.');
    }
}
