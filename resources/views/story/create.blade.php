@extends('layouts.app')
@section('title','Generar Cuento')
@section('content')
<div class="card" style="max-width:640px;margin:0 auto;">
    <h1 style="font-size:1.3rem;font-weight:700;color:var(--color-secondary);margin:0 0 1rem;">Generar Cuento</h1>
    <form method="post" action="{{ route('stories.generate') }}">@csrf
        <div class="form-group">
            <label for="genre">Género</label>
            <select id="genre" name="genre" required style="width:100%;padding:.7rem .8rem;border:1px solid var(--color-border);border-radius:10px;background:var(--color-bg-soft);">
                <option value="aventura">Aventura</option>
                <option value="fantasia">Fantasía</option>
                <option value="comedia">Comedia</option>
                <option value="ciencia ficción">Ciencia ficción</option>
                <option value="misterio">Misterio</option>
                <option value="terror">Terror</option>
            </select>
        </div>
        <div class="form-group">
            <label for="tone">Tono</label>
            <select id="tone" name="tone" required style="width:100%;padding:.7rem .8rem;border:1px solid var(--color-border);border-radius:10px;background:var(--color-bg-soft);">
                <option value="divertido">Divertido</option>
                <option value="tierno">Tierno</option>
                <option value="educativo">Educativo</option>
                <option value="motivador">Motivador</option>
                <option value="misterioso">Misterioso</option>
            </select>
        </div>
        <div class="form-group">
            <label for="length">Duración</label>
            <select id="length" name="length" required style="width:100%;padding:.7rem .8rem;border:1px solid var(--color-border);border-radius:10px;background:var(--color-bg-soft);">
                <option value="corto">Corto</option>
                <option value="medio">Medio</option>
                <option value="largo">Largo</option>
                <option value="larguisimo">Larguísimo</option>
            </select>
        </div>
        <button class="btn-primary" type="submit">Generar</button>
    </form>
</div>
@endsection
