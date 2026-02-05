<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cuentos donde el héroe es tu hijo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        :root{
            --primary: rgb(38,186,165);   /* PROTAGONISTA */
            --secondary: rgb(55,95,122);  /* SOPORTE */
            --dark: #0b1c26;
            --light: #f9fefe;
            --muted: #6b8b9b;
            --radius: 18px;
        }

        *{box-sizing:border-box;margin:0;padding:0}
        body{
            font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(180deg, #f4fffd, #e8f7f4);
            color: var(--dark);
        }

        a{text-decoration:none}

        .container{
            width: min(1100px, 92%);
            margin: auto;
        }

        /* HEADER */
        header{
            padding: 20px 0;
        }

        nav{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            font-weight:900;
            font-size:22px;
            color: var(--primary);
        }

        .nav-actions a{
            margin-left:12px;
            font-weight:700;
            color: var(--secondary);
        }

        .btn-primary{
            background: var(--primary);
            color:#fff;
            padding:14px 22px;
            border-radius: var(--radius);
            font-weight:800;
            display:inline-block;
            box-shadow: 0 10px 25px rgba(38,186,165,.35);
        }

        .btn-secondary{
            border:2px solid var(--primary);
            color: var(--primary);
            padding:12px 20px;
            border-radius: var(--radius);
            font-weight:800;
        }

        /* HERO */
        .hero{
            padding: 70px 0 90px;
            text-align:center;
        }

        .hero h1{
            font-size: clamp(36px, 6vw, 56px);
            font-weight:900;
            line-height:1.05;
            color: var(--secondary);
        }

        .hero h1 span{
            color: var(--primary);
        }

        .hero p{
            max-width:650px;
            margin: 24px auto 36px;
            font-size:18px;
            color: var(--muted);
        }

        .hero-buttons{
            display:flex;
            justify-content:center;
            gap:18px;
            flex-wrap:wrap;
        }

        /* SECTION */
        section{
            padding: 90px 0;
        }

        .section-title{
            text-align:center;
            margin-bottom: 50px;
        }

        .section-title h2{
            font-size:36px;
            font-weight:900;
            color: var(--secondary);
        }

        .section-title h2 span{
            color: var(--primary);
        }

        .section-title p{
            max-width:620px;
            margin: 18px auto 0;
            color: var(--muted);
            font-size:17px;
        }

        /* CARDS */
        .grid{
            display:grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap:30px;
        }

        .card{
            background:#fff;
            padding:36px 30px;
            border-radius: var(--radius);
            box-shadow: 0 12px 30px rgba(0,0,0,.06);
            text-align:center;
        }

        .card h3{
            color: var(--primary);
            font-size:22px;
            margin-bottom:14px;
            font-weight:900;
        }

        .card p{
            color: var(--muted);
            font-size:16px;
            line-height:1.5;
        }

        /* PRO */
        .pro{
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color:#fff;
            border-radius: 40px;
            padding: 80px 40px;
            text-align:center;
        }

        .pro h2{
            font-size:40px;
            font-weight:900;
            margin-bottom:18px;
        }

        .pro p{
            max-width:650px;
            margin:auto;
            font-size:18px;
            opacity:.95;
        }

        .pro ul{
            margin:40px auto;
            max-width:500px;
            list-style:none;
            text-align:left;
        }

        .pro ul li{
            margin-bottom:14px;
            font-size:17px;
            font-weight:600;
        }

        /* FOOTER */
        footer{
            padding: 60px 0;
            text-align:center;
            color: var(--muted);
            font-size:14px;
        }
    </style>
</head>

<body>

<header>
    <div class="container">
        <nav>
            <div class="logo">Cuentos para tu hijo</div>
            <div class="nav-actions">
                @auth
                    <a href="{{ route('dashboard') }}">Entrar</a>
                @else
                    <a href="{{ route('login') }}">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn-primary">Crear cuenta</a>
                @endauth
            </div>
        </nav>
    </div>
</header>

<main>

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <h1>
                Cuentos donde <span>tu hijo</span><br>
                es el héroe de la historia
            </h1>

            <p>
                Historias creadas con su nombre, sus gustos y su forma de ser.
                Leer deja de ser obligación y se convierte en una experiencia personal.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('register') }}" class="btn-primary">Crear cuento para mi hijo</a>
                <a href="#como-funciona" class="btn-secondary">Ver cómo funciona</a>
            </div>
        </div>
    </section>

    <!-- COMO FUNCIONA -->
    <section id="como-funciona">
        <div class="container">
            <div class="section-title">
                <h2>No son cuentos genéricos.<br><span>Son cuentos para tu hijo</span></h2>
                <p>
                    Cuando el niño se ve dentro de la historia,
                    la lectura deja de ser aburrida.
                </p>
            </div>

            <div class="grid">
                <div class="card">
                    <h3>Tu hijo es el protagonista</h3>
                    <p>
                        Su nombre aparece en el cuento.
                        Él vive la aventura, toma decisiones y aprende valores.
                    </p>
                </div>

                <div class="card">
                    <h3>Historias según su edad</h3>
                    <p>
                        El cuento se adapta a su nivel para que disfrute leer
                        sin frustrarse.
                    </p>
                </div>

                <div class="card">
                    <h3>Comprensión lectora</h3>
                    <p>
                        Después del cuento hay preguntas simples
                        para asegurar que entendió lo que leyó.
                    </p>
                </div>
            </div>
        </div>
    </section>
<!-- PLANES -->
<section id="planes">
    <div class="container">

        <div class="section-title">
            <h2>
                Empieza gratis.<br>
                <span>Hazlo inolvidable con Pro</span>
            </h2>
            <p>
                Tu hijo puede empezar hoy mismo.
                Y si quieres guardar sus historias para siempre, Pro es para ti.
            </p>
        </div>

        <div class="grid" style="max-width:900px;margin:auto">

            <!-- PLAN GRATIS -->
            <div class="card">
                <h3 style="color:var(--secondary)">Plan Gratis</h3>
                <p style="margin-bottom:24px">
                    Ideal para comenzar y ver cómo tu hijo
                    se entusiasma con la lectura.
                </p>

                <ul style="list-style:none;text-align:left;color:var(--muted);font-size:16px">
                    <li>✔ Tu hijo es el protagonista del cuento</li>
                    <li>✔ Historias personalizadas con su nombre</li>
                    <li>✔ Cuentos según su edad</li>
                    <li>✔ Preguntas de comprensión</li>
                    <li>✔ Guardar cuentos favoritos</li>
                </ul>

                <div style="margin-top:30px">
                    <a href="{{ route('register') }}" class="btn-secondary">
                        Empezar gratis
                    </a>
                </div>
            </div>

            <!-- PLAN PRO -->
            <div class="card" style="border:3px solid var(--primary)">
                <h3>Plan Pro</h3>
                <p style="margin-bottom:24px">
                    Para familias que quieren convertir
                    cada cuento en un recuerdo.
                </p>

                <ul style="list-style:none;text-align:left;color:var(--muted);font-size:16px">
                    <li>✔ Todo lo del plan Gratis</li>
                    <li>✔ Cuentos más largos y detallados</li>
                    <li>✔ Descargar cuentos en PDF</li>
                    <li>✔ Imprimir historias para casa o escuela</li>
                    <li>✔ Ilustraciones en los cuentos</li>
                    <li>✔ Guardar historias como recuerdo</li>
                </ul>

                <div style="margin-top:30px">
                    <a href="{{ route('register') }}" class="btn-primary">
                        Quiero Pro
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

    <!-- PRO -->
    <section>
        <div class="container">
            <div class="pro">
                <h2>Guarda sus historias para siempre</h2>
                <p>
                    Con la versión Pro puedes crear cuentos más largos,
                    descargarlos en PDF e imprimirlos como recuerdo.
                </p>

                <ul>
                    <li>✔ Cuentos más largos</li>
                    <li>✔ PDF listo para imprimir</li>
                    <li>✔ Historias para antes de dormir</li>
                    <li>✔ Recuerdos que no se pierden</li>
                </ul>

                <a href="{{ route('register') }}" class="btn-primary">Empezar ahora</a>
            </div>
        </div>
    </section>

</main>

<footer>
    © {{ date('Y') }} Cuentos para tu hijo · Leer también es amar
</footer>

</body>
</html>
