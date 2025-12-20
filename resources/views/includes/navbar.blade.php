<nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-dark border-bottom shadow-sm">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand fw-bold text-warning" href="/">NesaNews</a>

    <!-- Toggle Mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Content -->
    <div class="collapse navbar-collapse" id="navbarContent">

      <!-- Menu Categories -->
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-2">
        <li class="nav-item">
          <a class="nav-link" href="/">Home</a>
        </li>

        @foreach (App\Models\NewsCategory::all() as $category)
          <li class="nav-item">
            <a class="nav-link" href="{{ Route('news.category', $category->slug) }}">
                {{ $category->title }}
            </a>
          </li>
        @endforeach
      </ul>

      <!-- Search -->
      <form action="{{ route('news.index') }}" method="get" class="d-flex me-3">
        <input name="search" class="form-control me-2" type="text" placeholder="Cari berita...">
      </form>

      <!-- ========================================== -->
      <!-- BAGIAN LOGIK LOGIN / PROFIL (YANG DIUBAH) -->
      <!-- ========================================== -->
      
      <ul class="navbar-nav">
        {{-- KONDISI 1: JIKA BELUM LOGIN (GUEST) --}}
        @guest
            <li class="nav-item">
                <a href="/dashboard/login" class="btn btn-warning text-dark fw-bold">Login</a>
            </li>
        @endguest

        {{-- KONDISI 2: JIKA SUDAH LOGIN (READER/AUTHOR/ADMIN) --}}
        @auth
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-white d-flex align-items-center gap-2" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" 
                                class="rounded-circle border" 
                                style="width: 35px; height: 35px; object-fit: cover;">
                        @else
                            <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center" 
                                style="width: 35px; height: 35px; font-size: 14px;">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif    
                      {{ Auth::user()->name }}
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="navbarDropdown">
                    
                    <!-- LINK: PROFIL SAYA -->
                    <!-- Ini akan mengarah ke form Edit User di dalam Dashboard Filament -->
                    <li>
                        <a class="dropdown-item" href="{{ url('/dashboard/users/' . Auth::id() . '/edit') }}">
                            Profil Saya
                        </a>
                    </li>

                    <!-- (Opsional) LINK: DASHBOARD ADMIN -->
                    <!-- Hanya muncul jika user BUKAN reader -->
                    @if(Auth::user()->role !== 'reader')
                        <li>
                            <a class="dropdown-item" href="/dashboard">Dashboard {{ Auth::user()->role }}</a>
                        </li>
                    @endif

                    <li><hr class="dropdown-divider"></li>

                    <!-- TOMBOL LOGOUT -->
                    <li>
                        <!-- Route ini adalah route bawaan Filament V3 untuk logout -->
                        <form action="{{ route('filament.dashboard.auth.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        @endauth
      </ul>
      <!-- ========================================== -->

    </div>
  </div>
</nav>

<!-- Spacer agar konten tidak ketutup navbar -->
<div style="height: 80px;"></div>