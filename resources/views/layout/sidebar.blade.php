<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="fas fa-book-reader"></i>
        </div>
        <div class="brand-text">
            <span>ARvl Studio</span>
            <small>Admin Panel</small>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin') ? 'active' : '' }}">
                <span class="menu-icon"><i class="fas fa-home"></i></span>
                <span>Welcome Admin</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.todos') }}" class="{{ request()->is('admin/todos*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="fas fa-list-check"></i></span>
                <span>Kelola Tugas</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.users') }}" class="{{ request()->is('admin/users*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="fas fa-users-gear"></i></span>
                <span>Kelola Pengguna</span>
            </a>
        </li>
    </ul>
</div>
