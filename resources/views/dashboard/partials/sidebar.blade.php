<aside class="sidebar" id="sidebar">
    <div class="relative h-full flex flex-col">
        <!-- Logo -->
        <div class="flex items-center gap-3 px-5 pt-6 pb-5">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background: #5a5ce8;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3" />
                    <path
                        d="M12 1v6m0 6v10m-7.07-13.93l4.24 4.24m5.66 5.66l4.24 4.24M1 12h6m6 0h10m-13.93 7.07l4.24-4.24m5.66-5.66l4.24-4.24" />
                </svg>
            </div>
            <span class="logo-text font-display font-bold text-white text-lg tracking-tight"
                style="transition: opacity 0.3s ease;">KRS App</span>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-1 pb-4" style="scrollbar-width: thin;">
            <div class="section-label">Master Data</div>
            <a href="/dashboard/home" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" onclick="setActive(this)">
                <i class="fa-solid fa-grid-2"></i>
                <span class="nav-text">Dashboard</span>
                <span class="nav-tooltip">Dashboard</span>
            </a>
            <a href="/dashboard/dosen/data_dosen" class="nav-item {{ request()->is('dashboard/dosen/*') ? 'active' : '' }}" onclick="setActive(this)">
                <i class="fa-solid fa-chart-pie"></i>
                <span class="nav-text">Data Dosen</span>
                <span class="nav-tooltip">Data Dosen</span>
            </a>
            <a href="/dashboard/prodi/data_prodi" class="nav-item {{ request()->is('dashboard/prodi/*') ? 'active' : '' }}" onclick="setActive(this)">
                <i class="fa-solid fa-wallet"></i>
                <span class="nav-text">Data Prodi</span>
                <span class="nav-tooltip">Data Prodi</span>
            </a>
            <a href="/dashboard/mahasiswa/data_mahasiswa" class="nav-item {{ request()->is('dashboard/mahasiswa/*') ? 'active' : '' }}" onclick="setActive(this)">
                <i class="fa-solid fa-users"></i>
                <span class="nav-text">Data Mahasiswa</span>
                <span class="nav-tooltip">Data Mahasiswa</span>
            </a>
            <a href="/dashboard/matakuliah/data_matakuliah" class="nav-item {{ request()->is('dashboard/matakuliah/*') ? 'active' : '' }}" onclick="setActive(this)">
                <i class="fa-solid fa-users"></i>
                <span class="nav-text">Data Matakuliah</span>
                <span class="nav-tooltip">Data Mahasiswa</span>
            </a>
        </nav>

        <!-- User Card -->
        <div class="sidebar-user">
            <div class="flex items-center gap-3">
                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&fit=crop&crop=face"
                    alt="Admin" class="w-9 h-9 rounded-xl object-cover flex-shrink-0">
                <div class="user-info min-w-0">
                    <p class="text-white text-sm font-semibold truncate">{{ $username }}</p>
                    <p class="text-slate-500 text-xs truncate">Admin</p>
                </div>
                <button class="ml-auto text-slate-500 hover:text-white transition-colors flex-shrink-0"
                    onclick="toggleSidebar()" title="Collapse">
                    <i class="fa-solid fa-angles-left text-xs"></i>
                </button>
            </div>
        </div>
    </div>
</aside>
