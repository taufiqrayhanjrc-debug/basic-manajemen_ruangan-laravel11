@extends('layouts.app')

@section('content')
<h2 class="mb-4">Tambah Jadwal Baru</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
        @if ($errors->has('msg'))
        <li>{{ $errors->first('msg') }}</li>
        @endif
    </ul>
</div>
@endif

<form action="{{ route('schedules.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="room_id" class="form-label">Ruangan</label>
        <select name="room_id" id="room_id" class="form-select" required>
            <option value="">-- Pilih Ruangan --</option>
            @foreach($rooms as $room)
            <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                {{ $room->name }} ({{ $room->capacity }} orang)
            </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="date" class="form-label">Tanggal</label>
        <input type="date" name="date" id="date" class="form-control" value="{{ old('date') }}" required>
    </div>

    <div class="mb-3">
        <label for="start_time" class="form-label">Waktu Mulai</label>
        <input type="time" name="start_time" id="start_time" class="form-control" value="{{ old('start_time') }}" required>
    </div>

    <div class="mb-3">
        <label for="end_time" class="form-label">Waktu Selesai</label>
        <input type="time" name="end_time" id="end_time" class="form-control" value="{{ old('end_time') }}" required>
    </div>

    <div class="mb-3">
        <label for="name" class="form-label">Nama Pemesan</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select" required>
            <option value="pending" {{ old('status')=='pending' ? 'selected' : '' }}>Pending</option>
            <option value="used" {{ old('status')=='used' ? 'selected' : '' }}>Terkonfirmasi</option>
            <option value="cancelled" {{ old('status')=='cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
