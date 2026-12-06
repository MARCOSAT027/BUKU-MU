<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Transaksi</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root { --teal: #015658; --bg-login: #e3ecf3; --amber: #f8b228; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Inter', system-ui, sans-serif; }

        .auth-shell { display: grid; grid-template-columns: minmax(0, 66fr) minmax(0, 34fr); min-height: 100vh; }

        .auth-left {
            background: var(--bg-login); display: flex; flex-direction: column; justify-content: center;
            gap: 2rem; padding: 2.5rem clamp(1.5rem, 7vw, 5.5rem);
        }
        .auth-brand { display: flex; align-items: center; gap: 1.25rem; }
        .logo-img { object-fit: contain; flex-shrink: 0; }
        .logo-fallback { display: grid; place-items: center; background: var(--amber); color: var(--teal); border-radius: 50%; flex-shrink: 0; }
        .brand-title { font-size: clamp(2rem, 4.4vw, 3.9rem); font-weight: 700; letter-spacing: -0.03em; color: var(--teal); margin: 0; line-height: 1.05; }
        .brand-sub { font-size: clamp(1rem, 1.9vw, 1.75rem); color: var(--teal); margin: 0.25rem 0 0; }

        .auth-card {
            background: #fff; border: 1px solid #fff; border-radius: 25px;
            box-shadow: 0 4px 4px rgba(0, 0, 0, 0.25); padding: 2.5rem; width: 100%; max-width: 640px;
        }
        .auth-title { font-size: clamp(2rem, 3.2vw, 2.8rem); font-weight: 700; letter-spacing: -0.03em; color: var(--teal); margin: 0; }
        .auth-subtitle { font-size: clamp(1.05rem, 1.9vw, 1.75rem); color: var(--teal); margin: 0.15rem 0 1.75rem; }

        .auth-field { position: relative; margin-bottom: 1rem; }
        .auth-field i { position: absolute; left: 1.1rem; top: 50%; transform: translateY(-50%); font-size: 1.5rem; color: var(--teal); }
        .auth-field input {
            width: 100%; height: 58px; background: #fff; border: 1px solid #000; border-radius: 10px;
            padding: 0 1rem 0 3.6rem; font-family: inherit; font-size: 1.1rem; color: var(--teal);
        }
        .auth-field input::placeholder { color: var(--teal); opacity: 0.9; }
        .auth-field input:focus { outline: none; box-shadow: 0 0 0 3px rgba(1, 86, 88, 0.25); }

        .auth-btn {
            width: 100%; height: 58px; margin-top: 1rem; background: var(--teal); color: #fff;
            border: 1px solid #000; border-radius: 10px; font-family: inherit; font-size: 1.1rem;
            font-weight: 500; letter-spacing: 0.02em; cursor: pointer; transition: background 0.2s;
        }
        .auth-btn:hover { background: #0a6f71; }
        .auth-btn:focus-visible { outline: 3px solid rgba(1, 86, 88, 0.4); outline-offset: 3px; }

        .auth-link { display: block; text-align: center; margin-top: 1rem; color: var(--teal); font-size: 1.1rem; text-decoration: none; }
        .auth-link:hover { text-decoration: underline; }

        .alert { border-radius: 10px; padding: 0.8rem 1rem; margin-bottom: 1.25rem; font-size: 0.95rem; }
        .alert ul { margin: 0; padding-left: 1.1rem; }
        .alert-danger { background: #fde2e2; color: #991b1b; }
        .alert-success { background: #d9f3ee; color: #0b5a4f; }

        .auth-photo { background-color: var(--teal); background-position: center; background-size: cover; background-repeat: no-repeat; }

        @media (max-width: 991px) {
            .auth-shell { grid-template-columns: 1fr; }
            .auth-photo { display: none; }
            .auth-left { justify-content: flex-start; padding: 2rem 1.25rem; }
            .auth-card { padding: 1.75rem 1.25rem; }
        }
    </style>
</head>

<body>
    @php $fotoAda = file_exists(public_path('images/foto-login.jpg')); @endphp

    <div class="auth-shell">
        <section class="auth-left">
            <div class="auth-brand">
                @include('partials.logo', ['size' => 120])
                <div>
                    <h1 class="brand-title">BUKUMU</h1>
                    <p class="brand-sub">Sistem Perpustakaan MUSABA</p>
                </div>
            </div>

            <div class="auth-card">
                @yield('content')
            </div>
        </section>

        <aside class="auth-photo" role="img" aria-label="Foto sekolah"
               @if ($fotoAda) style="background-image: url('{{ asset('images/foto-login.jpg') }}');" @endif></aside>
    </div>
</body>
</html>
