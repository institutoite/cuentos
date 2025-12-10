<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $story->title ?? 'Cuento' }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: rgb(55,95,122);
            margin: 0;
            padding: 1.5rem 2rem 3rem 2rem;
            background: #f0fdfb;
        }
        .header {
            display: table;
            width: 100%;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: white;
            border-radius: 20px;
            border: 3px solid rgb(38,186,165);
        }
        .header-logo {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
        }
        .header-logo img {
            width: 70px;
            height: auto;
            border-radius: 10px;
        }
        .header-content {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }
        .header h2 {
            margin: 0 0 0.5rem 0;
            color: rgb(38,186,165);
            font-size: 1.4rem;
            font-weight: 700;
        }
        .contact-info {
            font-size: 0.75rem;
            color: rgb(55,95,122);
            line-height: 1.5;
            font-weight: 600;
        }
        .contact-info a {
            color: rgb(38,186,165);
            text-decoration: none;
        }
        h1 {
            text-align: center;
            color: rgb(55,95,122);
            margin: 1.5rem 0;
            font-size: 2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgb(38,186,165);
            color: white;
            padding: 1rem;
            border-radius: 15px;
        }
        article {
            white-space: pre-line;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-top: 1rem;
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            border: 3px dashed rgba(38,186,165,0.5);
            color: rgb(55,95,122);
        }
        .qr-section {
            margin-top: 1.5rem;
            text-align: center;
            page-break-inside: avoid;
            background: rgba(38,186,165,0.1);
            padding: 1rem;
            border-radius: 15px;
            border: 3px solid rgb(38,186,165);
        }
        .qr-section img {
            width: 220px;
            height: 220px;
            border-radius: 10px;
            background: white;
            padding: 10px;
        }
        .qr-text {
            margin-top: 0.8rem;
            font-size: 0.95rem;
            color: rgb(55,95,122);
            font-weight: 600;
        }
        .image-section {
            margin-top: 1.5rem;
            text-align: center;
            page-break-inside: avoid;
            background: rgba(55,95,122,0.1);
            padding: 1rem;
            border-radius: 15px;
            border: 3px solid rgb(55,95,122);
        }
        .image-section img {
            max-width: 400px;
            height: auto;
            border-radius: 10px;
            border: 2px solid rgb(38,186,165);
        }
        .questions-section {
            margin-top: 2rem;
            padding: 1.5rem;
            background: rgba(38,186,165,0.15);
            border-radius: 20px;
            page-break-inside: avoid;
            border: 3px solid rgb(38,186,165);
        }
        .questions-section h2 {
            color: rgb(55,95,122);
            font-size: 1.4rem;
            margin-top: 0;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: 700;
            background: rgb(38,186,165);
            color: white;
            padding: 0.5rem;
            border-radius: 10px;
        }
        .questions-section ol {
            margin: 0;
            padding-left: 1.5rem;
        }
        .questions-section li {
            margin-bottom: 1rem;
            line-height: 1.6;
            font-size: 1rem;
            font-weight: 600;
            color: rgb(55,95,122);
        }
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1rem 2rem;
            background: rgb(55,95,122);
            text-align: center;
            font-size: 0.85rem;
            color: white;
            border-top: 4px solid rgb(38,186,165);
        }
        footer .offer {
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 0.3rem;
            color: rgb(38,186,165);
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-logo">
            <img src="{{ public_path('images/logo.png') }}" alt="Logo Instituto ITE">
        </div>
        <div class="header-content">
            <h2>ITE EDUCABOL - Cuentos Personalizados</h2>
            <div class="contact-info">
                📞 +591 71039910 | 📧 info@ite.com.bo<br>
                🌐 Facebook: @ite_educabol | Instagram: @ite_educabol | TikTok: @ite_educabol
            </div>
        </div>
    </div>

    <h1>{{ $story->title ?? 'Cuento' }}</h1>
    <article>{{ $story->content }}</article>

    @if(!empty($story->metadata['include_qr']) && !empty($story->metadata['crypto_uri']))
        <div class="qr-section">
            <img src="https://chart.googleapis.com/chart?cht=qr&chs=360x360&chl={{ urlencode($story->metadata['crypto_uri']) }}" alt="QR Code">
            <div class="qr-text">{{ $story->metadata['crypto_uri'] }}</div>
        </div>
    @endif

    @if(!empty($story->metadata['image']))
        <div class="image-section">
            @if(!empty($story->metadata['image']['url']))
                @php
                    $imagePath = storage_path('app/public/story_images/' . basename($story->metadata['image']['url']));
                @endphp
                @if(file_exists($imagePath))
                    <img src="{{ $imagePath }}" alt="Ilustración">
                @endif
            @endif
        </div>
    @endif

    @if(!empty($story->metadata['questions']))
        <div class="questions-section">
            <h2>Preguntas de Comprensión</h2>
            <ol>
                @foreach($story->metadata['questions'] as $question)
                    <li>{{ $question }}</li>
                @endforeach
            </ol>
        </div>
    @endif

    <footer>
        <div class="offer">Ofrecemos clases de apoyo escolar personalizadas para potenciar el aprendizaje de tu hijo</div>
        <div>Contáctanos: +591 71324941 | info@ite.com.bo</div>
    </footer>
</body>
</html>
