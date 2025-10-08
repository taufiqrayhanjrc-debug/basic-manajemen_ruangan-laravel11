@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">{{ $title }}</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan input:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pemesanan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="room_id" class="form-label">Pilih Ruangan <span class="text-danger">*</span></label>
            <select name="room_id" required>
    @foreach(App\Models\Room::all() as $room)
        <option value="{{ $room->id }}">{{ $room->name }}</option>
    @endforeach
</select>
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Tanggal Pemesanan <span class="text-danger">*</span></label>
            <input type="date" name="date" id="date" class="form-control" value="{{ old('date') }}" required>
        </div>

        <div class="mb-3">
            <label for="start_time" class="form-label">Waktu Mulai <span class="text-danger">*</span></label>
            <input type="time" name="start_time" id="start_time" class="form-control" value="{{ old('start_time') }}" required>
        </div>

        <div class="mb-3">
            <label for="end_time" class="form-label">Waktu Selesai <span class="text-danger">*</span></label>
            <input type="time" name="end_time" id="end_time" class="form-control" value="{{ old('end_time') }}" required>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama Pemesan <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Nama lengkap" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="department" class="form-label">Departemen <span class="text-danger">*</span></label>
            <select name="department" id="department" class="form-select" required>
                <option value="" disabled selected>Pilih departemen</option>
                @foreach($departments as $department)
                    <option value="{{ $department }}" {{ old('department') == $department ? 'selected' : '' }}>{{ $department }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="purpose" class="form-label">Tujuan Penggunaan <span class="text-danger">*</span></label>
            <textarea name="purpose" id="purpose" class="form-control" rows="3" placeholder="Jelaskan tujuan penggunaan" required>{{ old('purpose') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="participant_count" class="form-label">Jumlah Peserta</label>
            <input type="number" name="participant_count" id="participant_count" class="form-control" placeholder="Jumlah peserta (opsional)" value="{{ old('participant_count') }}" min="1">
        </div>

        <div class="mb-3">
            <label for="additional_equipment" class="form-label">Peralatan Tambahan</label>
            <select name="additional_equipment" id="additional_equipment" class="form-select">
                <option value="" disabled selected>Pilih peralatan tambahan (opsional)</option>
                <option value="proyektor" {{ old('additional_equipment') == 'proyektor' ? 'selected' : '' }}>Proyektor</option>
                <option value="speaker" {{ old('additional_equipment') == 'speaker' ? 'selected' : '' }}>Speaker</option>
                <option value="microphone" {{ old('additional_equipment') == 'microphone' ? 'selected' : '' }}>Microphone</option>
                <option value="lainnya" {{ old('additional_equipment') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Kirim Pemesanan</button>
    </form>
</div>
@endsection
