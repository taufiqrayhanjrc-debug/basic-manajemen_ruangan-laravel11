@extends('layouts.app')

@section('content')
<h1>Daftar Ruangan</h1>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama Ruangan</th>
            <th>Kapasitas</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rooms as $room)
        <tr>
            <td>{{ $room->name }}</td>
            <td>{{ $room->capacity }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="2">Tidak ada data ruangan.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
