<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <!-- <i class="fas fa-laugh-wink"></i> -->
                </div>
                <div class="sidebar-brand-text mx-3">Toko Seragam Rizky</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ request()->is('dashboard') ? 'active' : ''}}">
                <a class="nav-link" href="/dashboard">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item {{ request()->is('stokbarang') ? 'active' : ''}}">
                <a class="nav-link" href="/stokbarang">
                <i class="fas fa-box fa-2x text-gray-300" aria-hidden="true"></i>
                    <span>Stok Barang</span></a>
            </li>
            <li class="nav-item {{ request()->is('kasir') ? 'active' : ''}}">
                <a class="nav-link" href="/kasir">
                <i class="fas fa-cash-register"></i>
                    <span>Kasir</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Manajemen Stok Barang
            </div>

            <!-- Nav Item - Tables -->
            <li class="nav-item {{ request()->is('barang') ? 'active' : ''}}">
                <a class="nav-link" href="/barang">
                    <i class="fa fa-indent" aria-hidden="true"></i>
                    <span>Stok Barang Masuk</span></a>
            </li>
            <li class="nav-item {{ request()->is('barangkeluar') ? 'active' : ''}}">
                <a class="nav-link" href="/barangkeluar">
                    <i class="fa fa-outdent" aria-hidden="true"></i>
                    <span>Stok Barang Keluar</span></a>
            </li>
            <li class="nav-item {{ request()->is('categories') ? 'active' : ''}}">
                <a class="nav-link" href="/categories">
                    <i class="fa fa-bars fa-2x text-gray-300"></i>
                    <span>Kategori Barang</span></a>
            </li>
            <li class="nav-item {{ request()->is('prediksi') ? 'active' : ''}}">
                <a class="nav-link" href="/prediksi">
                    <i class="fas fa-chart-bar"></i>
                    <span>Prediksi Stok</span></a>
            </li>

             <!-- Divider -->
             <hr class="sidebar-divider">
             
            <!-- Heading -->
            <div class="sidebar-heading">
                Laporan
            </div>
            <li class="nav-item {{ request()->is('barangMasuk') ? 'active' : ''}}">
                <a class="nav-link" href="/barangMasuk">
                <i class="fa fa-folder-open" aria-hidden="true"></i>
                    <span>Stok Barang Masuk</span></a>
            </li>
            <li class="nav-item {{ request()->is('barangKeluar') ? 'active' : ''}}">
                <a class="nav-link" href="/barangKeluar">
                <i class="fa fa-folder-open" aria-hidden="true"></i>
                    <span>Transaksi</span></a>
            </li>

            <!-- Divider -->
             <hr class="sidebar-divider">

            <!-- Heading -->
            <li class="nav-item {{ request()->is('kelola-user') ? 'active' : ''}}">
                <a class="nav-link" href="/kelola-user">
                <i class="fa fa-user" aria-hidden="true"></i>
                    <span>Kelola User</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
            @auth

    <!-- @if(auth()->user()->role == 'admin')
        <li><a href="/dashboard">Dashboard</a></li>
        <li><a href="/barang">Barang</a></li>
    @endif -->

    @if(auth()->user()->role == 'kasir')
        <li><a href="{{ route('kasir.index') }}">Kasir</a></li>
    @endif

@endauth
</ul>