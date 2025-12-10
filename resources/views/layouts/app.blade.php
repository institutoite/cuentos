<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title','Cuentos')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap');
        :root {
            --color-primary: rgb(38,186,165);
            --color-secondary: rgb(55,95,122);
            --color-border: rgba(38,186,165,0.2);
        }
        * { font-family: 'Quicksand', 'Comic Sans MS', cursive; }
        .app-shell { min-height:100vh; background:linear-gradient(135deg, #f0fdfb 0%, #e8f4ff 100%); }
        .app-nav { display:flex; align-items:center; justify-content:space-between; padding:1.2rem 2rem; background:var(--color-secondary); color:#fff; border-bottom:5px solid var(--color-primary); box-shadow:0 4px 12px rgba(0,0,0,0.15); }
        .app-nav a { color:#fff; text-decoration:none; font-weight:700; margin-right:1.5rem; font-size:1.05rem; transition:all 0.3s; }
        .app-nav a:hover { transform:translateY(-2px); color:var(--color-primary); }
        .app-nav .brand { font-size:1.5rem; font-weight:700; letter-spacing:1px; color:var(--color-primary); text-shadow:2px 2px 0 rgba(0,0,0,0.1); }
        .app-container { width:100%; max-width:1100px; margin:2rem auto; padding:0 1.5rem 3rem; }
        .card { background:#fff; border:4px solid var(--color-primary); border-radius:25px; padding:2rem 1.8rem; box-shadow:0 8px 20px rgba(38,186,165,0.2); }
        table.styled { width:100%; border-collapse:collapse; }
        table.styled th,table.styled td { padding:.8rem 1rem; text-align:left; font-size:1.05rem; }
        table.styled thead { background:var(--color-primary); color:#fff; font-weight:700; }
        table.styled thead th { border-radius:12px 12px 0 0; }
        table.styled tbody tr { border-bottom:2px solid var(--color-border); transition:background 0.2s; }
        table.styled tbody tr:hover { background:rgba(38,186,165,0.05); }
        .btn-small { display:inline-block; background:var(--color-primary); color:#fff; padding:.6rem 1.2rem; border-radius:20px; font-size:.9rem; font-weight:700; text-decoration:none; border:none; cursor:pointer; transition:all 0.3s; box-shadow:0 4px 8px rgba(38,186,165,0.3); }
        .btn-small:hover { background:var(--color-secondary); transform:translateY(-2px); box-shadow:0 6px 12px rgba(55,95,122,0.4); }
        .status-msg { margin-bottom:1.5rem; padding:1rem 1.2rem; border-radius:15px; background:rgba(38,186,165,0.15); color:var(--color-secondary); font-size:1rem; font-weight:700; border:3px solid var(--color-primary); }
        .favorite { color:#ffd700; font-size:1.3rem; }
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