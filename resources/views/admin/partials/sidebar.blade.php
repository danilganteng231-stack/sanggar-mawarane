<aside class="admin-sidebar">
    <div class="admin-sidebar-logo">MAWA RANE</div>

    <nav class="admin-sidebar-menu">
        <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-link">
            <span class="admin-sidebar-icon">🏠</span> Dashboard
        </a>
        <a href="{{ route('admin.kegiatans.index') }}" class="admin-sidebar-link">
            <span class="admin-sidebar-icon">📋</span> Kegiatan
        </a>
        <a href="{{ route('admin.galeris.index') }}" class="admin-sidebar-link">
            <span class="admin-sidebar-icon">🖼️</span> Galeri
        </a>
        <a href="{{ route('admin.layanans.index') }}" class="admin-sidebar-link">
            <span class="admin-sidebar-icon">💼</span> Layanan
        </a>
        <a href="{{ route('admin.setting.index') }}" class="admin-sidebar-link">
            <span class="admin-sidebar-icon">🎨</span> Background
        </a>
        <a href="{{ route('admin.logout') }}" class="admin-sidebar-link admin-sidebar-logout">
            <span class="admin-sidebar-icon">🚪</span> Logout
        </a>
    </nav>
</aside>
