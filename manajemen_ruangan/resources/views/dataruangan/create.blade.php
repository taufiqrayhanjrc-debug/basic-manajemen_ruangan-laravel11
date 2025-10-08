@extends('layouts.app')

@section('content')
<h1>Tambah Ruangan Baru</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('dataruangan.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name">Nama Ruangan</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
        <label for="location">Lokasi</label>
        <input type="text" name="location" id="location" class="form-control" value="{{ old('location') }}" required>
    </div>

    <div class="mb-3">
        <label for="capacity">Kapasitas</label>
        <input type="number" name="capacity" id="capacity" class="form-control" value="{{ old('capacity') }}" required min="1">
    </div>

    <div class="mb-3">
        <label for="status">Status Ruangan</label>
        <select name="status" id="status" class="form-select" required>
            <option value="">Pilih status</option>
            <option value="digunakan" {{ old('status') == 'digunakan' ? 'selected' : '' }}>Sedang Digunakan</option>
            <option value="tidak digunakan" {{ old('status') == 'tidak digunakan' ? 'selected' : '' }}>Tidak Digunakan</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection
