@extends('layouts.app')
@section('title', $story->title ?? 'Cuento')
@section('content')
<div class="card" style="max-width:860px;margin:0 auto;">
    <h1 style="font-size:1.6rem;font-weight:700;color:var(--color-secondary);margin:0 0 1rem;">{{ $story->title ?? 'Cuento' }}</h1>
    <article style="white-space:pre-line;font-size:1.02rem;line-height:1.55;color:#2f414a;margin-bottom:1.4rem;">{{ $story->content }}</article>
    <h2 style="font-size:1.15rem;font-weight:700;color:var(--color-secondary);margin:0 0 .6rem;">Preguntas</h2>
    <ol style="margin:0 0 1.2rem 1.2rem; padding:0; font-size:.92rem; color:#2f414a;">
        @foreach($questions as $q)<li style="margin-bottom:.4rem;">{{ $q }}</li>@endforeach
    </ol>
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;">
        <form method="post" action="{{ route('stories.favorite',$story) }}" style="display:inline-block;">@csrf<button type="submit" class="btn-secondary" style="width:auto;padding:.55rem 1rem;">{{ $story->is_favorite ? 'Quitar Favorito' : 'Marcar Favorito' }}</button></form>
        <a href="{{ route('stories.index') }}" class="btn-primary" style="width:auto;padding:.55rem 1rem;">Volver</a>
    </div>
</div>
@endsection
