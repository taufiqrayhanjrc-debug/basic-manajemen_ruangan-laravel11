@extends('layouts.app')

@section('content')
<h1>{{ $title }}</h1>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Ruangan</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Nama Pemesan</th>
            <th>Departemen</th>
            <th>Tujuan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pemesanans as $pemesanan)
            <tr>
                <td>{{ $pemesanan->room->name }}</td>
                <td>{{ $pemesanan->date->format('d-m-Y') }}</td>
                <td>{{ $pemesanan->start_time }} - {{ $pemesanan->end_time }}</td>
                <td>{{ $pemesanan->name }}</td>
                <td>{{ $pemesanan->department }}</td>
                <td>{{ $pemesanan->purpose }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
