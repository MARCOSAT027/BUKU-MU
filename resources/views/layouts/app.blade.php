<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --teal: #015658;
            --teal-2: #008d87;
            --mint: #85ccc2;
            --aqua: #199fa2;
            --amber: #f8b228;
            --blue: #2c8bf0;
            --violet: #8967ea;
            --bg: #f1fcfd;
            --line: #d7eaf3;
            --line-soft: #e0eff7;
            --muted: #6c93a8;
            --ink: #426a87;
            --ink-dark: #174761;
        }

        body { font-family: 'Inter', system-ui, sans-serif; background: var(--bg); color: var(--ink); margin: 0; }

        /* ---------- Rangka halaman ---------- */
        .shell { display: flex; min-height: 100vh; }
        .main-col { flex: 1; min-width: 0; display: flex; flex-direction: column; }

        /* ---------- Sidebar ---------- */
        .sidebar {
            width: 280px; flex-shrink: 0; background: var(--teal); color: #fff;
            display: flex; flex-direction: column; padding: 2rem 1.5rem;
            position: sticky; top: 0; height: 100vh;
        }
        .side-brand { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 2.5rem; }
        .brand-text { font-size: 1.5rem; font-weight: 700; letter-spacing: -0.03em; line-height: 1.1; }
        .logo-img { object-fit: contain; flex-shrink: 0; }
        .logo-fallback { display: grid; place-items: center; background: var(--amber); color: var(--teal); border-radius: 50%; flex-shrink: 0; }

        .side-nav { display: flex; flex-direction: column; gap: 1.1rem; }
        .nav-item {
            display: flex; align-items: center; gap: 0.85rem; width: 100%;
            padding: 0.9rem 1rem; border: 1px solid rgba(255, 255, 255, 0.85);
            background: transparent; color: #fff; text-decoration: none; text-align: left;
            font-family: inherit; font-weight: 600; font-size: 1.05rem;
            transition: background 0.2s, color 0.2s;
        }
        .nav-item i { font-size: 1.4rem; }
        .nav-item:hover { background: rgba(255, 255, 255, 0.12); color: #fff; }
        .nav-item.active, .nav-item.active:hover { background: #fff; color: var(--teal); }
        button.nav-item { cursor: pointer; }
        .side-logout { margin-top: auto; }

        /* ---------- Bilah atas ---------- */
        .topbar {
            background: #fff; min-height: 72px; padding: 0 2.5rem;
            display: flex; align-items: center; justify-content: flex-end; gap: 2rem;
        }
        .search input {
            width: min(360px, 40vw); border: 1px solid var(--teal); background: #fff;
            color: var(--teal); padding: 0.5rem 0.9rem; font-size: 1rem; font-family: inherit;
        }
        .search input::placeholder { color: var(--teal); opacity: 0.8; }
        .search input:focus { outline: 3px solid rgba(1, 86, 88, 0.25); }
        .user-chip { display: flex; align-items: center; gap: 0.6rem; color: var(--teal); font-weight: 500; }
        .avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--teal); color: #fff; display: grid; place-items: center; font-size: 1.3rem; }

        .content { padding: 2rem 2.5rem 3rem; max-width: 1240px; width: 100%; }

        /* ---------- Judul ---------- */
        .head-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
        .page-title { font-size: clamp(1.9rem, 3.4vw, 2.6rem); font-weight: 700; letter-spacing: -0.03em; color: var(--teal); margin: 0 0 0.25rem; }
        .page-sub { color: var(--teal); opacity: 0.8; margin: 0; }

        /* ---------- Tombol ---------- */
        .btn-navy, .btn-soft, .btn-delete {
            border: none; padding: 0.6rem 1.2rem; border-radius: 5px; font-family: inherit;
            font-weight: 600; font-size: 0.95rem; text-decoration: none; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            transition: background 0.2s, transform 0.2s;
        }
        .btn-navy, .btn-soft { background: var(--teal); color: #fff; }
        .btn-navy:hover, .btn-soft:hover { background: #0a6f71; color: #fff; transform: translateY(-1px); }
        .btn-delete { background: #e5484d; color: #fff; }
        .btn-delete:hover { background: #cf3a3f; color: #fff; }
        .btn-sm-pill { padding: 0.3rem 0.9rem; font-size: 0.85rem; }
        .btn-sm-pill.btn-soft { color: var(--mint); }
        .form-actions { display: flex; justify-content: flex-end; flex-wrap: wrap; gap: 0.6rem; margin-top: 0.5rem; }
        .form-actions .btn-navy { background: var(--teal-2); }
        .form-actions .btn-navy:hover { background: #007974; }
        .form-actions .btn-soft { background: #eff6f9; color: var(--muted); }
        .form-actions .btn-soft:hover { background: #e2eef4; color: var(--muted); }

        /* ---------- Alert ---------- */
        .alert { border-radius: 8px; border: none; margin-bottom: 1.25rem; font-size: 0.92rem; }
        .alert-success { background: #d9f3ee; color: #0b5a4f; }
        .alert-danger { background: #fde2e2; color: #991b1b; }

        /* ---------- Kartu statistik ---------- */
        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
        .stat { border-radius: 20px; padding: 1.25rem 1.5rem; min-height: 132px; color: #fff; display: flex; flex-direction: column; justify-content: center; }
        .stat .label { font-size: 1.05rem; }
        .stat .value { font-size: 2.4rem; font-weight: 700; letter-spacing: -0.03em; line-height: 1.15; }
        .stat:nth-child(1) { background: var(--aqua); }
        .stat:nth-child(2) { background: var(--amber); color: #4a3300; } /* teks gelap agar terbaca di atas kuning */
        .stat:nth-child(3) { background: var(--blue); }
        .stat:nth-child(4) { background: var(--violet); }

        /* ---------- Panel dan tabel ---------- */
        .panel { background: #fff; border: 1px solid var(--line-soft); border-radius: 10px; box-shadow: 0 4px 10px rgba(1, 86, 88, 0.12); padding: 1.5rem; margin-bottom: 1.5rem; }
        .panel h2 { font-size: 1.05rem; font-weight: 700; color: var(--ink-dark); margin: 0 0 1rem; }
        .panel-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; }
        .panel-head h2 { margin: 0; }

        .content .table { --bs-table-bg: transparent; margin: 0; border: 1px solid var(--mint); }
        .content .table th, .content .table td { border: 1px solid var(--mint); padding: 0.7rem 0.9rem; vertical-align: middle; }
        .content .table th { background: #d9d9d9; color: var(--teal); font-weight: 600; font-size: 0.92rem; white-space: nowrap; }
        .content .table td { color: var(--teal); font-size: 0.93rem; }

        .empty { text-align: center; color: var(--muted); padding: 2rem 0 1rem; }
        .empty i { font-size: 2rem; display: block; margin-bottom: 0.5rem; }

        .badge-status { display: inline-block; padding: 0.2rem 0.8rem; border-radius: 6px; font-size: 0.82rem; font-weight: 600; }
        .s-menunggu { background: #ffda7c; color: #9b711e; }
        .s-diproses { background: #cfe5ff; color: #1e5aa8; }
        .s-selesai  { background: #c9f0e6; color: #0b6b59; }
        .s-ditolak  { background: #ffd6d6; color: #a12a2a; }

        /* ---------- Formulir ---------- */
        .form-card { background: #fff; border: 1px solid #eaf4f8; border-radius: 6px; padding: 1.5rem; box-shadow: 0 4px 10px rgba(1, 86, 88, 0.08); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.25rem 1.5rem; }
        .form-grid .full { grid-column: 1 / -1; }
        .field { margin-bottom: 1rem; }
        .field label { display: block; font-weight: 600; color: var(--ink-dark); font-size: 0.95rem; margin-bottom: 0.35rem; }
        .input, .select, .textarea {
            width: 100%; background: #fff; border: 1px solid var(--line); border-radius: 6px;
            padding: 0.65rem 0.9rem; color: var(--ink-dark); font-family: inherit; font-size: 0.95rem;
        }
        .input::placeholder, .textarea::placeholder { color: var(--muted); }
        .input:focus, .select:focus, .textarea:focus { outline: none; border-color: var(--teal-2); box-shadow: 0 0 0 3px rgba(0, 141, 135, 0.15); }
        .textarea { min-height: 120px; resize: vertical; }
        .filter-form { display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center; margin-bottom: 1.5rem; }
        .filter-form .select { width: auto; min-width: 180px; }

        /* ---------- Detail ---------- */
        .kv { display: grid; grid-template-columns: 150px 1fr; gap: 0.5rem; margin-bottom: 0.7rem; }
        .kv .k { color: var(--ink); font-size: 0.92rem; }
        .kv .k::after { content: " :"; }
        .kv .v { color: var(--ink-dark); font-weight: 500; white-space: pre-line; word-break: break-word; }
        .photo { max-width: 100%; max-height: 360px; border-radius: 10px; }
        .respon-box { background: var(--bg); border-left: 4px solid var(--mint); border-radius: 6px; padding: 1rem; color: var(--teal); white-space: pre-line; }

        a:focus-visible, button:focus-visible { outline: 3px solid var(--mint); outline-offset: 2px; }

        /* ---------- Responsif ---------- */
        @media (max-width: 991px) {
            .shell { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; padding: 1.25rem 1rem; }
            .side-brand { margin-bottom: 1rem; }
            .side-nav { flex-direction: row; flex-wrap: wrap; gap: 0.6rem; }
            .nav-item { width: auto; padding: 0.6rem 0.9rem; font-size: 0.95rem; }
            .side-logout { margin-top: 0.6rem; }
            .topbar { padding: 0.75rem 1rem; }
            .content { padding: 1.25rem 1rem 2rem; }
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 767px) {
            .form-grid { grid-template-columns: 1fr; }
            .kv { grid-template-columns: 1fr; gap: 0; }
        }
        @media (max-width: 575px) {
            .stat-grid { grid-template-columns: 1fr; }
            .search { flex: 1; }
            .search input { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            .btn-navy, .btn-soft, .btn-delete, .nav-item { transition: none; }
        }

        /* ---------- Perpustakaan: status tambahan ---------- */
        .s-dipinjam     { background: #cfe5ff; color: #1e5aa8; }
        .s-dikembalikan { background: #c9f0e6; color: #0b6b59; }
        .s-terlambat    { background: #ffd6d6; color: #a12a2a; }

        /* ---------- Perpustakaan: kartu buku ---------- */
        .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem; }
        .book-card { background: #fff; border: 1px solid var(--line-soft); border-radius: 10px; box-shadow: 0 4px 10px rgba(1, 86, 88, 0.12); overflow: hidden; display: flex; flex-direction: column; }
        .book-cover { aspect-ratio: 3 / 4; background: var(--bg); display: grid; place-items: center; color: var(--mint); font-size: 3.2rem; overflow: hidden; }
        .book-cover img { width: 100%; height: 100%; object-fit: cover; }
        .book-body { padding: 1rem; display: flex; flex-direction: column; gap: 0.3rem; flex: 1; }
        .book-title { font-size: 1rem; font-weight: 700; color: var(--teal); line-height: 1.25; margin: 0; }
        .book-author { color: var(--ink); font-size: 0.88rem; margin: 0; }
        .book-meta { display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; font-size: 0.82rem; color: var(--muted); margin-top: auto; padding-top: 0.5rem; }
        .badge-kategori { background: #e3f4f2; color: var(--teal-2); border-radius: 6px; padding: 0.15rem 0.6rem; font-size: 0.78rem; font-weight: 600; }
        .stok-habis { color: #a12a2a; font-weight: 600; }
        .book-body .btn-navy { width: 100%; justify-content: center; text-align: center; margin-top: 0.6rem; }
        .btn-navy:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
        .thumb { width: 44px; height: 58px; object-fit: cover; border-radius: 4px; }
        .modal-content { border: none; border-radius: 12px; }
        .modal-title { color: var(--teal); font-weight: 700; }
        .book-info { background: var(--bg); border-left: 4px solid var(--mint); border-radius: 6px; padding: 0.8rem 1rem; margin-bottom: 1rem; color: var(--teal); }
        .book-info strong { display: block; }
    </style>
</head>

<body>
    <div class="shell">

        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="side-brand">
                @include('partials.logo', ['size' => 78])
                <span class="brand-text">BUKU MU</span>
            </div>

            <nav class="side-nav" aria-label="Menu utama">
                @if (session('role') === 'admin')
                    <a href="{{ route('admin.peminjaman.index') }}"
                       class="nav-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-check"></i> Peminjaman
                    </a>
                    <a href="{{ route('admin.buku.index') }}"
                       class="nav-item {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                        <i class="bi bi-book"></i> Kelola Buku
                    </a>
                    <a href="{{ route('admin.denda.index') }}"
                       class="nav-item {{ request()->routeIs('admin.denda.*') ? 'active' : '' }}">
                        <i class="bi bi-cash-coin"></i> Denda Anggota
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                       class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                    <a href="{{ route('pengguna.buku.index') }}"
                       class="nav-item {{ request()->routeIs('pengguna.buku.*') ? 'active' : '' }}">
                        <i class="bi bi-book"></i> Buku-buku
                    </a>
                    <a href="{{ route('pengguna.peminjaman.index') }}"
                       class="nav-item {{ request()->routeIs('pengguna.peminjaman.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i> Peminjaman Saya
                    </a>
                @endif
            </nav>

            <form action="{{ route('logout') }}" method="POST" class="side-logout">
                @csrf
                <button type="submit" class="nav-item">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </aside>

        <!-- Kolom utama -->
        <div class="main-col">
            <header class="topbar">
                <div class="search" id="searchBox">
                    <input type="search" id="search" placeholder="Cari" aria-label="Cari di tabel">
                </div>
                <div class="user-chip">
                    <span class="avatar"><i class="bi bi-person-fill"></i></span>
                    <span>{{ \Illuminate\Support\Str::limit(session('user_name'), 20) }}</span>
                </div>
            </header>

            <main class="content">
                @if (session('success'))
                    <div class="alert alert-success d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i> <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill"></i> <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Kolom "Cari": menyaring baris tabel yang sedang tampil
        (function () {
            const box = document.getElementById('searchBox');
            const input = document.getElementById('search');
            const rows = document.querySelectorAll('.content table tbody tr');

            if (!rows.length) { box.hidden = true; return; }

            input.addEventListener('input', function () {
                const q = this.value.toLowerCase().trim();
                rows.forEach(function (row) {
                    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>