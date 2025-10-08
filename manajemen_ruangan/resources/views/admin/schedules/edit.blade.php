@extends('layouts.app')

@section('content')
<h1>Edit Jadwal</h1>

<form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="room_id" class="form-label">Ruangan</label>
        <select name="room_id" id="room_id" class="form-select" required>
            @foreach($rooms as $room)
            <option value="{{ $room->id }}" {{ (old('room_id', $schedule->room_id) == $room->id) ? 'selected' : '' }}>
                {{ $room->name }}
            </option>
            @endforeach
        </select>
        @error('room_id')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="date" class="form-label">Tanggal</label>
        <input type="date" name="date" id="date" class="form-control" required value="{{ old('date', $schedule->date->format('Y-m-d')) }}">
        @error('date')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="start_time" class="form-label">Waktu Mulai</label>
        <input type="time" name="start_time" id="start_time" class="form-control" required value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}">
        @error('start_time')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="end_time" class="form-label">Waktu Selesai</label>
        <input type="time" name="end_time" id="end_time" class="form-control" required value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}">
        @error('end_time')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="name" class="form-label">Nama Pemesan</label>
        <input type="text" name="name" id="name" class="form-control" required value="{{ old('name', $schedule->name) }}">
        @error('name')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select" required>
            <option value="pending" {{ (old('status', $schedule->status) == 'pending') ? 'selected' : '' }}>Pending</option>
            <option value="used" {{ (old('status', $schedule->status) == 'used') ? 'selected' : '' }}>Terkonfirmasi</option>
            <option value="cancelled" {{ (old('status', $schedule->status) == 'cancelled') ? 'selected' : '' }}>Dibatalkan</option>
        </select>
        @error('status')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
