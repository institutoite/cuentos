@php($errorsBag = $errors ?? null)
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registro - Cuentos</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
</head>
<body class="auth-layout">
    <div class="auth-card">
        <div class="auth-icon">✎</div>
        <h1>Crear cuenta</h1>
        <p class="auth-subtitle">Regístrate para empezar a generar cuentos.</p>
        @if($errorsBag && $errorsBag->any())
            <div role="alert" class="text-sm mb-3" style="color:#c0392b;font-weight:600;">
                {{ $errorsBag->first() }}
            </div>
        @endif
        <form method="post" action="{{ route('register') }}" novalidate>
            @csrf
            <div class="form-group">
                <label for="name">Nombre</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" />
            </div>
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" />
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="password-wrapper">
                    <input id="password" type="password" name="password" required autocomplete="new-password" />
                    <button type="button" class="password-toggle" aria-label="Mostrar contraseña" data-target="password">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <div class="password-wrapper">
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <button type="button" class="password-toggle" aria-label="Mostrar contraseña" data-target="password_confirmation">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
            </div>
            <button class="btn-secondary" type="submit">Crear cuenta</button>
        </form>
        <div class="auth-switch">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></div>
    </div>
    <script>
        document.querySelectorAll('.password-toggle').forEach(function(btn){
            var targetId = btn.getAttribute('data-target');
            var input = document.getElementById(targetId);
            if(!input) return;
            btn.addEventListener('click', function(){
                var isText = input.type === 'text';
                input.type = isText ? 'password' : 'text';
                btn.setAttribute('aria-label', isText ? 'Mostrar contraseña' : 'Ocultar contraseña');
                btn.classList.toggle('active', !isText);
            });
        });
    </script>
</body>
</html>