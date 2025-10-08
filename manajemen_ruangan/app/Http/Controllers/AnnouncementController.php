<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::paginate(10);
        return view('admin.announcements.index', compact('announcements'))->with('title', 'Daftar Pengumuman');
    }

    public function create()
    {
        return view('admin.announcements.create')->with('title', 'Tambah Pengumuman');
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Announcement::create($request->all());
        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'))->with('title', 'Edit Pengumuman');
    }

    public function update(Request $request, Announcement $announcement)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $announcement->update($request->all());
        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
