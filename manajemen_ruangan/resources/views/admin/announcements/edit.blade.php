@extends('layouts.app')

@section('content')
<h1>Edit Pengumuman</h1>

<form action="{{ route('announcements.update', $announcement->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="message" class="form-label">Pesan</label>
        <textarea name="message" id="message" class="form-control" rows="4" required>{{ old('message', $announcement->message) }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('announcements.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
