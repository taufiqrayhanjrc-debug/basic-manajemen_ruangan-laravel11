@extends('layouts.app')

@section('content')
<h1>Edit Ruangan</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('dataruangan.update', $ruangan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Nama Ruangan</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $ruangan->name) }}" required>
    </div>

    <div class="mb-3">
        <label for="location" class="form-label">Lokasi</label>
        <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $ruangan->location) }}" required>
    </div>

    <div class="mb-3">
        <label for="capacity" class="form-label">Kapasitas</label>
        <input type="number" class="form-control" id="capacity" name="capacity" min="1" value="{{ old('capacity', $ruangan->capacity) }}" required>
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select" required>
            <option value="digunakan" {{ old('status', $ruangan->status) == 'digunakan' ? 'selected' : '' }}>Sedang Digunakan</option>
            <option value="tidak digunakan" {{ old('status', $ruangan->status) == 'tidak digunakan' ? 'selected' : '' }}>Tidak Digunakan</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('dataruangan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
