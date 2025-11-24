<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title','Cuentos')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
    <style>
        :root {
            --color-primary: rgb(38,186,165);
            --color-secondary: rgb(55,95,122);
            --color-border: #e6eef0;
        }
        .app-shell { min-height:100vh; background:#f6f9f9; }
        .app-nav { display:flex; align-items:center; justify-content:space-between; padding:.9rem 1.6rem; background:linear-gradient(90deg,var(--color-secondary),var(--color-primary)); color:#fff; }
        .app-nav a { color:#fff; text-decoration:none; font-weight:600; margin-right:1rem; }
        .app-nav a:hover { text-decoration:underline; }
        .app-nav .brand { font-size:1.15rem; font-weight:700; letter-spacing:.5px; }
        .app-container { width:100%; max-width:1100px; margin:1.6rem auto; padding:0 1.2rem 3rem; }
        .card { background:#fff; border:1px solid var(--color-border); border-radius:16px; padding:1.4rem 1.3rem 1.2rem; box-shadow:0 4px 14px -4px rgba(0,0,0,.12); }
        table.styled { width:100%; border-collapse:collapse; }
        table.styled th,table.styled td { padding:.65rem .7rem; text-align:left; }
        table.styled thead { background:var(--color-secondary); color:#fff; }
        table.styled tbody tr { border-bottom:1px solid var(--color-border); }
        .btn-small { display:inline-block; background:var(--color-primary); color:#fff; padding:.45rem .8rem; border-radius:8px; font-size:.75rem; font-weight:600; text-decoration:none; }
        .btn-small:hover { background:rgb(33,164,146); }
        .status-msg { margin-bottom:1rem; padding:.6rem .8rem; border-radius:8px; background:#e7f9f6; color:#167a6c; font-size:.82rem; font-weight:600; }
        .favorite { color:#e3b500; }
    </style>
    @stack('head')
</head>
<body class="app-shell">
    <nav class="app-nav">
        <div class="brand">Cuentos Personalizados</div>
        <div class="links">
            <a href="{{ route('stories.index') }}">Mis Cuentos</a>
            <a href="{{ route('stories.create') }}">Nuevo</a>
            <a href="{{ route('profile.edit') }}">Perfil</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline-block; margin:0;">
                @csrf
                <button type="submit" style="background:none;border:none;color:#fff;font-weight:600;cursor:pointer;">Salir</button>
            </form>
        </div>
    </nav>
    <main class="app-container">
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>