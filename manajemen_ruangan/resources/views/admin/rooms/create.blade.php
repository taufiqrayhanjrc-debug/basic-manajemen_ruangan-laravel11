@extends('layouts.app')

@section('content')
<h2>{{ $title }}</h2>

<form action="{{ route('rooms.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Nama Ruangan</label>
        <input type="text" name="name" id="name" class="form-control" required value="{{ old('name') }}">
    </div>
    <div class="mb-3">
        <label for="capacity" class="form-label">Kapasitas</label>
        <input type="number" name="capacity" id="capacity" class="form-control" required value="{{ old('capacity') }}">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
</form>
@endsection
