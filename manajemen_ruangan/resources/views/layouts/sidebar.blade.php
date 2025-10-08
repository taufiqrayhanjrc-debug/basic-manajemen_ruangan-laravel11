<nav id="sidebar" class="p-3">
    <h4 class="text-center py-3">RoomManager</h4>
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
