@extends('layouts.app')

@section('content')
<h2 class="mb-4">Daftar Jadwal</h2>

<div class="mb-3 d-flex justify-content-between align-items-center">
    <div>
        <!-- Anda bisa tambahkan filter atau informasi lain di sini -->
    </div>
    <a href="{{ route('schedules.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i> Daftar Jadwal
    </a>
</div>

<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>Ruangan</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Nama Pemesan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($schedules as $schedule)
        <tr>
            <td>{{ $schedule->room->name }}</td>
            <td>{{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>
            <td>{{ $schedule->name }}</td>
            <td>
                @if(in_array($schedule->status, ['used', 'terkonfirmasi']))
                <span class="badge bg-success">Terkonfirmasi</span>
                @elseif(in_array($schedule->status, ['pending', 'tertunda']))
                <span class="badge bg-warning text-dark">Tertunda</span>
                @else
                <span class="badge bg-secondary">{{ ucfirst($schedule->status) }}</span>
                @endif
            </td>
            <td>
                <a href="{{ route('schedules.edit', $schedule->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus jadwal?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Belum ada jadwal.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
