@extends('layouts.app')

@section('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('content')
<h2 class="mb-5 fw-semibold">{{ $title ?? 'Dashboard' }}</h2>

<div class="row g-4 mb-5">
    @foreach ([
        ['label' => 'Total Ruangan', 'value' => $totalRooms],
        ['label' => 'Ruangan Terpakai Hari Ini', 'value' => $roomsUsedToday],
        ['label' => 'Total Jadwal Minggu Ini', 'value' => $totalSchedulesWeek],
        ['label' => 'Jadwal Tertunda', 'value' => $pendingSchedulesWeek]
    ] as $stat)
        <div class="col-md-3">
            <div class="card p-4 text-center shadow-sm rounded">
                <h5 class="text-secondary mb-2">{{ $stat['label'] }}</h5>
                <h1 class="fw-bold">{{ $stat['value'] }}</h1>
            </div>
        </div>
    @endforeach
</div>

<div class="card mb-5 p-4 shadow-sm rounded">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-semibold">Penggunaan Ruangan (Minggu Ini)</h5>
        <a href="{{ route('rooms.index') }}" class="link-primary align-self-center">Lihat Semua</a>

    </div>
    <div style="position: relative; height: 180px; width: 100%; padding-left: 15px; padding-right: 15px;">
        <canvas id="weeklyUsageChart"></canvas>
    </div>
</div>


<div class="row g-5">
    <div class="col-md-8">
        <div class="card p-4 shadow-sm rounded">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 fw-semibold">Jadwal Hari Ini ({{ \Carbon\Carbon::today()->format('d M Y') }})</h5>
                <a href="{{ route('schedules.index') }}" class="link-primary align-self-center">Lihat Semua</a>

            </div>

            @if ($schedulesToday->isEmpty())
                <p class="text-center text-muted">Belum ada jadwal hari ini.</p>
            @else
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Ruangan</th>
                            <th>Waktu</th>
                            <th>Kegiatan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($schedulesToday as $schedule)
                            <tr>
                                <td>{{ $schedule->room->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>
                                <td>{{ $schedule->name }}</td>
                                <td>
                                    @if(in_array($schedule->status, ['used', 'terkonfirmasi']))
                                        <span class="badge bg-success">Terkonfirmasi</span>
                                    @elseif(in_array($schedule->status, ['pending', 'tertunda']))
                                        <span class="badge bg-warning text-dark">Tertunda</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($schedule->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 shadow-sm rounded">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 fw-semibold">Ruangan Tersedia</h5>
                <a href="{{ route('rooms.index') }}" class="link-primary align-self-center">Lihat Semua</a>
            </div>
            <ul class="list-group list-group-flush">
                @foreach ($rooms as $room)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <i class="fa fa-door-open me-2"></i> {{ $room->name }}
                        <span class="badge bg-primary rounded-pill">{{ $room->capacity }} orang</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<div class="card p-4 mb-5 shadow-sm rounded">
    <h5 class="mb-4 fw-semibold">Pengumuman</h5>
    <ul class="list-unstyled mb-0">
        @forelse ($announcements as $announcement)
            <li class="border-bottom py-3">{{ $announcement->message }}</li>
        @empty
            <li class="text-muted">Tidak ada pengumuman.</li>
        @endforelse
    </ul>
</div>
@endsection

@php
    $labelsJson = json_encode(array_column($weeklyUsage, 'date'));
    $dataJson = json_encode(array_column($weeklyUsage, 'count'));
@endphp

@section('scripts')
<script>
    const weeklyUsageLabels = {!! $labelsJson !!};
    const weeklyUsageData = {!! $dataJson !!};

    const ctx = document.getElementById('weeklyUsageChart').getContext('2d');

    const weeklyUsageChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: weeklyUsageLabels,
            datasets: [{
                label: 'Jumlah Pemakaian',
                data: weeklyUsageData,
                backgroundColor: '#4e73df',
                barPercentage: 0.7,       // Mengurangi lebar bar agar jarak antar bar lebih baik
                categoryPercentage: 0.8   // Mengatur kategori bar agar memenuhi area
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { maxRotation: 0, minRotation: 0 },
                },
                y: { beginAtZero: true }
            },
            plugins: {
                legend: { display: false },
                tooltip: { enabled: true }
            },
            layout: {
                padding: {
                    left: 0,
                    right: 0,
                    top: 0,
                    bottom: 0
                }
            }
        }
    });
</script>
@endsection

