@extends('layouts.app')
@section('title', $story->title ?? 'Cuento')
@section('content')
<div class="card" style="max-width:860px;margin:0 auto;">
    <h1 style="font-size:1.6rem;font-weight:700;color:var(--color-secondary);margin:0 0 1rem;">{{ $story->title ?? 'Cuento' }}</h1>
    <article style="white-space:pre-line;font-size:1.02rem;line-height:1.55;color:#2f414a;margin-bottom:1.4rem;">{{ $story->content }}</article>
    @if(!empty($story->metadata['include_qr']) && !empty($story->metadata['crypto_uri']))
        <div style="margin-bottom:1rem;">
            <h3 style="font-size:1rem;font-weight:700;color:var(--color-secondary);">QR de pago / dirección</h3>
            <img src="https://chart.googleapis.com/chart?cht=qr&chs=240x240&chl={{ urlencode($story->metadata['crypto_uri']) }}" alt="QR" style="width:150px;height:150px;border:1px solid var(--color-border);padding:8px;border-radius:8px;" />
            <div style="margin-top:.6rem;color:#5b6b73;font-size:.9rem;">{{ $story->metadata['crypto_uri'] }}</div>
        </div>
    @endif
    @if(!empty($story->metadata['image']))
        <div style="margin-bottom:1rem;">
            <h3 style="font-size:1rem;font-weight:700;color:var(--color-secondary);">Ilustración del cuento</h3>
            @if(!empty($story->metadata['image']['url']))
                <img src="{{ $story->metadata['image']['url'] }}" alt="Ilustración" style="max-width:100%;height:auto;border:1px solid var(--color-border);border-radius:8px;" />
            @elseif(!empty($story->metadata['image']['b64']))
                <img src="data:image/png;base64,{{ $story->metadata['image']['b64'] }}" alt="Ilustración" style="max-width:100%;height:auto;border:1px solid var(--color-border);border-radius:8px;" />
            @else
                <div style="color:#a33;">No se pudo generar la imagen: {{ $story->metadata['image']['error'] ?? 'error' }}</div>
            @endif
        </div>
    @endif
    <h2 style="font-size:1.15rem;font-weight:700;color:var(--color-secondary);margin:0 0 .6rem;">Preguntas</h2>
    <ol style="margin:0 0 1.2rem 1.2rem; padding:0; font-size:.92rem; color:#2f414a;">
        @foreach($questions as $q)<li style="margin-bottom:.4rem;">{{ $q }}</li>@endforeach
    </ol>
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
