@extends('layouts.app')

@section('content')
<h1>Tambah Pengumuman</h1>

<form action="{{ route('announcements.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="message" class="form-label">Pesan</label>
        <textarea name="message" id="message" class="form-control" rows="4" required>{{ old('message') }}</textarea>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('announcements.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
