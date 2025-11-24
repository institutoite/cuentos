@extends('layouts.app')
@section('title', $story->title ?? 'Cuento PDF')
@section('content')
<div style="max-width:760px;margin:0 auto;padding:1rem;font-family:Georgia, serif;color:#222;">
    <h1 style="text-align:center;color:rgb(38,186,165);">{{ $story->title ?? 'Cuento' }}</h1>
    <article style="white-space:pre-line;font-size:1.05rem;line-height:1.6;margin-top:1rem;">{{ $story->content }}</article>

    @if(!empty($story->metadata['include_qr']) && !empty($story->metadata['crypto_uri']))
        <div style="margin-top:1.2rem;text-align:center;">
            <img src="https://chart.googleapis.com/chart?cht=qr&chs=360x360&chl={{ urlencode($story->metadata['crypto_uri']) }}" alt="QR" style="width:220px;height:220px;" />
            <div style="margin-top:.8rem;font-size:.95rem;color:#333;">{{ $story->metadata['crypto_uri'] }}</div>
        </div>
    @endif
    @if(!empty($story->metadata['image']))
        <div style="margin-top:1.2rem;text-align:center;">
            @if(!empty($story->metadata['image']['url']))
                <img src="{{ $story->metadata['image']['url'] }}" alt="Ilustración" style="width:360px;height:auto;" />
            @elseif(!empty($story->metadata['image']['b64']))
                <img src="data:image/png;base64,{{ $story->metadata['image']['b64'] }}" alt="Ilustración" style="width:360px;height:auto;" />
            @endif
        </div>
    @endif

    <footer style="margin-top:2rem;font-size:.85rem;color:#666;text-align:center;">Generado por Cuentos Personalizados</footer>
</div>
@endsection
