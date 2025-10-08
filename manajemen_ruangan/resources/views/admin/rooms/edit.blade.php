@extends('layouts.app')

@section('content')
<h2>{{ $title }}</h2>

<form action="{{ route('rooms.update', $room->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Nama Ruangan</label>
        <input type="text" name="name" id="name" class="form-control" required value="{{ old('name', $room->name) }}">
    </div>
    <div class="mb-3">
        <label for="capacity" class="form-label">Kapasitas</label>
        <input type="number" name="capacity" id="capacity" class="form-control" required value="{{ old('capacity', $room->capacity) }}">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
