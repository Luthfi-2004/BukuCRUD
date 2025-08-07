<div class="col-md-3 col-lg-2 d-md-block sidebar collapse" id="sidebarMenu">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }} text-white" 
                   href="{{ route('dashboard') }}">
                    <i class="bi bi-house-door me-2"></i>
                    Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }} text-white" 
                   href="{{ route('books.index') }}">
                    <i class="bi bi-book me-2"></i>
                    Manajemen Buku
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase">
            <span>Aksi Cepat</span>
        </h6>
        
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('books.create') }}">
                    <i class="bi bi-plus-circle me-2"></i>
                    Tambah Buku Baru
                </a>
            </li>
        </ul>
    </div>
</div>