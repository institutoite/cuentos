@extends('layouts.app')
@section('title','Mis Cuentos')
@section('content')
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1rem;">
        <h1 style="font-size:2rem;font-weight:700;color:var(--color-secondary);margin:0;text-shadow:3px 3px 0 rgba(38,186,165,0.2);">📚 Mis Cuentos Mágicos 📚</h1>
        <a href="{{ route('stories.create') }}" class="btn-small">Nuevo Cuento</a>
    </div>
    @if(session('status'))<div class="status-msg">{{ session('status') }}</div>@endif
    <div style="overflow-x:auto;">
        <table class="styled">
            <thead>
                <tr><th>Título</th><th>Género</th><th>Longitud</th><th>Fav</th><th></th></tr>
            </thead>
            <tbody>
            @foreach($stories as $s)
                <tr>
                    <td><a href="{{ route('stories.show',$s) }}" style="color:var(--color-primary);font-weight:600;">{{ $s->title ?? 'Sin título' }}</a></td>
                    <td>{{ $s->genre }}</td>
                    <td>{{ $s->length }}</td>
                    <td>{!! $s->is_favorite ? '<span class="favorite">★</span>' : '☆' !!}</td>
                    <td>
                        <form method="post" action="{{ route('stories.favorite',$s) }}" style="display:inline-block;">@csrf<button class="btn-small" style="background:var(--color-secondary);">Toggle</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top:1rem;">{{ $stories->links() }}</div>
</div>
@endsection
