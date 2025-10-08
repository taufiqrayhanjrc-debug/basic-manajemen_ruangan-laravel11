@extends('layouts.app')

@section('content')
<h1>Daftar Ruangan</h1>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('dataruangan.create') }}" class="btn btn-primary mb-3">Tambah Ruangan</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama Ruangan</th>
            <th>Lokasi</th>
            <th>Kapasitas</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rooms as $room)
        <tr>
            <td>{{ $room->name }}</td>
            <td>{{ $room->location }}</td>
            <td>{{ $room->capacity }}</td>
            <td>
                @if($room->status == 'digunakan')
                    <span class="badge text-bg-success">Sedang Digunakan</span>
                @else
                    <span class="badge text-bg-secondary">Tidak Digunakan</span>
                @endif
            </td>
            <td>
                <a href="{{ route('dataruangan.edit', $room->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('dataruangan.destroy', $room->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Apakah yakin ingin menghapus ruangan ini?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
