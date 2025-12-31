<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Home - Sahabat Warga</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css" rel="stylesheet">
</head>

<body>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <img src="assets/logo.jpg" alt="Sahabat Warga Logo" class="logo">
                <h3 class="site-title">Sahabat Warga</h3>
            </div>
            <label for="sidebar-toggle" class="sidebar-toggle-label">
                <!-- < i class='bx  bx-home-alt'  ></i>  -->
            </label>
        </div>

        <div class="sidebar-content">
            <ul class="nav-menu">
                <li class="nav-item active">
                    <a href="home" class="nav-link">
                        <i class='bx  bx-home-alt'></i>
                        <span>Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="buatlaporan" class="nav-link">
                        <i class='bx  bx-edit'></i>
                        <span>Buat Laporan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="laporansaya" class="nav-link">
                        <i class='bx  bx-clipboard-detail'></i>
                        <span>Laporan Saya</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="notifikasi" class="nav-link">
                        <i class='bx  bx-bell'></i>
                        <span>Notifikasi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="kotaktinjauan" class="nav-link">
                        <i class='bx  bx-contact-book'></i>
                        <span>Kotak Tinjauan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class='bx bx-log-out'></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <p>© 2023 Sahabat Warga</p>
        </div>
    </div>

    <!-- MAIN -->
    <main class="content">
        <h2>📰 Berita & Informasi Warga</h2>

        <div class="berita-container">
            @foreach ($beritas as $berita)
                <a href="{{ route('berita.show', $berita->id) }}" class="berita-card">
                    <div class="berita-img">
                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="gambar berita">
                        <div class="img-overlay"></div>
                    </div>

                    <div class="berita-body">
                        <h4>{{ $berita->judul }}</h4>
                        <p>{{ Str::limit($berita->deskripsi, 120) }}</p>
                        <small>{{ $berita->created_at->format('d M Y') }}</small>
                    </div>
                </a>
            @endforeach
        </div>



    </main>

</body>

</html>
