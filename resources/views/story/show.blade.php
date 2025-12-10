@extends('layouts.app')
@section('title', $story->title ?? 'Cuento')
@section('content')
<div class="card" style="max-width:900px;margin:0 auto;">
    <h1 style="font-size:2.2rem;font-weight:700;color:var(--color-secondary);margin:0 0 1.5rem;text-align:center;text-shadow:3px 3px 0 rgba(38,186,165,0.2);">📖 {{ $story->title ?? 'Cuento' }} 📖</h1>
    <article style="white-space:pre-line;font-size:1.15rem;line-height:1.75;color:var(--color-secondary);margin-bottom:2rem;padding:1.5rem;background:rgba(38,186,165,0.05);border-radius:20px;border:3px dashed rgba(38,186,165,0.3);">{{ $story->content }}</article>
    @if(!empty($story->metadata['include_qr']) && !empty($story->metadata['crypto_uri']))
        <div style="margin-bottom:1.5rem;padding:1rem;background:rgba(38,186,165,0.1);border-radius:20px;border:3px solid var(--color-primary);">
            <h3 style="font-size:1.3rem;font-weight:700;color:var(--color-primary);margin:0 0 1rem;">📱 Código QR de Pago</h3>
            <img src="https://chart.googleapis.com/chart?cht=qr&chs=240x240&chl={{ urlencode($story->metadata['crypto_uri']) }}" alt="QR" style="width:180px;height:180px;border:3px solid var(--color-primary);padding:10px;border-radius:15px;background:white;" />
            <div style="margin-top:.6rem;color:#5b6b73;font-size:.9rem;">{{ $story->metadata['crypto_uri'] }}</div>
        </div>
    @endif
    @if(!empty($story->metadata['image']))
        <div style="margin-bottom:1.5rem;padding:1rem;background:rgba(55,95,122,0.1);border-radius:20px;border:3px solid var(--color-secondary);">
            <h3 style="font-size:1.3rem;font-weight:700;color:var(--color-secondary);margin:0 0 1rem;">🎨 Ilustración del Cuento</h3>
            @if(!empty($story->metadata['image']['url']))
                <img src="{{ $story->metadata['image']['url'] }}" alt="Ilustración" style="max-width:100%;height:auto;border:3px solid var(--color-secondary);border-radius:20px;" />
            @elseif(!empty($story->metadata['image']['b64']))
                <img src="data:image/png;base64,{{ $story->metadata['image']['b64'] }}" alt="Ilustración" style="max-width:100%;height:auto;border:3px solid var(--color-secondary);border-radius:20px;" />
            @else
                <div style="color:#a33;">No se pudo generar la imagen: {{ $story->metadata['image']['error'] ?? 'error' }}</div>
            @endif
        </div>
    @endif
    <div style="padding:1.5rem;background:rgba(38,186,165,0.1);border-radius:20px;border:3px solid var(--color-primary);margin-bottom:1.5rem;">
        <h2 style="font-size:1.5rem;font-weight:700;color:var(--color-primary);margin:0 0 1rem;text-align:center;">❓ Preguntas de Comprensión ❓</h2>
        <ol style="margin:0;padding-left:1.5rem;font-size:1.05rem;color:var(--color-secondary);font-weight:600;">
            @foreach($questions as $q)<li style="margin-bottom:.8rem;line-height:1.6;">{{ $q }}</li>@endforeach
        </ol>
    </div>
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;">
        <form method="post" action="{{ route('stories.favorite',$story) }}" style="display:inline-block;">@csrf<button type="submit" class="btn-secondary" style="width:auto;padding:.55rem 1rem;">{{ $story->is_favorite ? 'Quitar Favorito' : 'Marcar Favorito' }}</button></form>
        @php($isPro = Auth::check() && Auth::user()->is_pro)
        @if($isPro)
            <a href="{{ route('stories.pdf',$story) }}" class="btn-small" style="background:var(--color-primary);padding:.45rem .8rem;">Descargar PDF</a>
            <button onclick="window.print()" class="btn-small" style="background:var(--color-secondary);padding:.45rem .8rem;">Imprimir</button>
        @else
            <span title="Pro" style="display:inline-block;padding:.45rem .8rem;border-radius:8px;background:#f3f3f3;color:#666;font-size:.9rem;">PDF / Imprimir (Pro)</span>
        @endif
        <a href="{{ route('stories.index') }}" class="btn-primary" style="width:auto;padding:.55rem 1rem;">Volver</a>
    </div>
</div>
@endsection
