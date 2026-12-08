<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-pen-nib"></i>
        </div>
        <div class="sidebar-brand-text mx-3">StationeryKu</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Manajemen Toko
    </div>

    <!-- Nav Item - Data Produk -->
    <li class="nav-item {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.produk.index') }}">
            <i class="fas fa-fw fa-box"></i>
            <span>Data Produk</span>
        </a>
    </li>
    <!-- Nav Item - Data Kategori -->
    <li class="nav-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.kategori.index') }}">
            <i class="fas fa-fw fa-tags"></i>
            <span>Data Kategori</span>
        </a>
    </li>
    
    <!-- Nav Item - Data Pengguna -->
    <li class="nav-item {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('admin.pengguna.index') }}">
        <i class="fas fa-fw fa-users"></i>
        <span>Data Pengguna</span>
    </a>
</li>
    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>