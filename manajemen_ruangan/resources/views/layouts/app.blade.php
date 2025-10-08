<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>M-Ruangan | {{ $title ?? 'Dashboard' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: Nunito, sans-serif;
            background-color: #f8f9fc;
        }
        #sidebar {
            min-height: 100vh;
            background: #1b1b2f;
            color: white;
            width: 220px;
        }
        #sidebar a {
            color: white;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
        }
        #sidebar a.active, #sidebar a:hover {
            background-color: #4e73df;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 0 15px rgb(0 0 0 / 10%);
        }
        .badge-status-terkonfirmasi {
            background-color: #1cc88a;
        }
        .badge-status-tertunda {
            background-color: #e74a3b;
        }
    </style>
    @yield('head')
</head>
<body>
    <div class="d-flex">
        {{-- Sidebar --}}
        <nav id="sidebar" class="p-3">
            <h4 class="text-center py-3">M-RUANGAN</h4>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt me-2"></i>Dashboard
            </a>
            <a href="{{ route('rooms.index') }}" class="{{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                <i class="fa fa-door-open me-2"></i>Ruangan
            </a>
            <a href="{{ route('schedules.index') }}" class="{{ request()->routeIs('schedules.*') ? 'active' : '' }}">
                <i class="fa fa-calendar-alt me-2"></i>Jadwal
            </a>
            <a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                <i class="fa fa-bullhorn me-2"></i>Pengumuman
            </a>
            <a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.*') ? 'active' : '' }}">
                <i class="fa fa-users me-2"></i>Pengguna
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="GET" style="display:none;">
                @csrf
            </form>
            <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();" class="text-danger mt-3 d-block">
                <i class="fa fa-sign-out-alt me-2"></i>Logout
            </a>
        </nav>

        {{-- Main Content --}}
        <div class="flex-grow-1">
            {{-- Header --}}
            <nav class="navbar navbar-expand navbar-light bg-white shadow-sm px-4">
                <form class="d-flex ms-auto" role="search">
                    <input class="form-control me-2" type="search" placeholder="Cari..." aria-label="Search" />
                    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i></button>
                </form>
                <div class="dropdown ms-3">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="rounded-circle bg-primary text-white p-2 me-2">MT </div>
                        <span>M-T REHAN </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li>
                            <a class="dropdown-item text-danger"
                               href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                               Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            {{-- Content --}}
            <main class="p-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
