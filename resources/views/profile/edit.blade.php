@extends('layouts.app')
@section('title','Perfil')
@section('content')
<div class="card" style="max-width:760px;margin:0 auto;">
    <h1 style="font-size:1.4rem;font-weight:700;color:var(--color-secondary);margin:0 0 1rem;">Perfil</h1>
    @if(session('status'))<div class="status-msg">{{ session('status') }}</div>@endif
    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">@csrf
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:1rem;">
            <div class="form-group"><label for="nombre_nino">Nombre del niño</label><input id="nombre_nino" name="nombre_nino" value="{{ old('nombre_nino',$user->nombre_nino) }}" /></div>
            <div class="form-group"><label for="fecha_nacimiento">Fecha nacimiento</label><input id="fecha_nacimiento" type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento',$user->fecha_nacimiento) }}" /></div>
            <div class="form-group"><label for="colegio">Colegio</label><input id="colegio" name="colegio" value="{{ old('colegio',$user->colegio) }}" /></div>
            <div class="form-group"><label for="grado">Grado / Curso</label><input id="grado" name="grado" value="{{ old('grado',$user->grado) }}" /></div>
            <div class="form-group"><label for="mascotas">Mascotas (coma)</label><input id="mascotas" name="mascotas" value="{{ old('mascotas',$user->mascotas) }}" /></div>
            <div class="form-group"><label for="telefono">Teléfono</label><input id="telefono" name="telefono" value="{{ old('telefono',$user->telefono) }}" /></div>
            <div class="form-group"><label for="pais">País</label><input id="pais" name="pais" value="{{ old('pais',$user->pais) }}" /></div>
            <div class="form-group"><label for="ciudad">Ciudad</label><input id="ciudad" name="ciudad" value="{{ old('ciudad',$user->ciudad) }}" /></div>
            <div class="form-group"><label for="color_favorito">Color favorito</label><input id="color_favorito" name="color_favorito" value="{{ old('color_favorito',$user->color_favorito) }}" /></div>
            <div class="form-group"><label for="comida_favorita">Comida favorita</label><input id="comida_favorita" name="comida_favorita" value="{{ old('comida_favorita',$user->comida_favorita) }}" /></div>
            <div class="form-group" style="grid-column:1/-1;"><label for="foto_perfil">Foto perfil</label><input id="foto_perfil" type="file" name="foto_perfil" accept="image/*" style="background:#fff;" /></div>
            <div class="form-group"><label for="deporte_favorito">Deporte favorito</label><input id="deporte_favorito" name="deporte_favorito" value="{{ old('deporte_favorito',$user->deporte_favorito) }}" /></div>
            <div class="form-group"><label for="hobby_principal">Hobby principal</label><input id="hobby_principal" name="hobby_principal" value="{{ old('hobby_principal',$user->hobby_principal) }}" /></div>
            <div class="form-group"><label for="materia_favorita">Materia favorita</label><input id="materia_favorita" name="materia_favorita" value="{{ old('materia_favorita',$user->materia_favorita) }}" /></div>
            <div class="form-group"><label for="sueno_profesion">Sueño profesión</label><input id="sueno_profesion" name="sueno_profesion" value="{{ old('sueno_profesion',$user->sueno_profesion) }}" /></div>
            <div class="form-group"><label for="idioma_nativo">Idioma nativo</label><input id="idioma_nativo" name="idioma_nativo" value="{{ old('idioma_nativo',$user->idioma_nativo) }}" /></div>
            <div class="form-group"><label for="idiomas">Otros idiomas</label><input id="idiomas" name="idiomas" value="{{ old('idiomas',$user->idiomas) }}" /></div>
            <div class="form-group"><label for="personaje_favorito">Personaje favorito</label><input id="personaje_favorito" name="personaje_favorito" value="{{ old('personaje_favorito',$user->personaje_favorito) }}" /></div>
            <div class="form-group"><label for="libro_favorito">Libro favorito</label><input id="libro_favorito" name="libro_favorito" value="{{ old('libro_favorito',$user->libro_favorito) }}" /></div>
            <div class="form-group"><label for="animal_favorito">Animal favorito</label><input id="animal_favorito" name="animal_favorito" value="{{ old('animal_favorito',$user->animal_favorito) }}" /></div>
            <div class="form-group"><label for="pronombre">Pronombre</label><input id="pronombre" name="pronombre" value="{{ old('pronombre',$user->pronombre) }}" /></div>
        </div>
        <div style="display:flex;gap:.8rem;flex-wrap:wrap;margin-top:1.3rem;">
            <button class="btn-primary" style="width:auto;">Guardar</button>
            <a href="{{ route('stories.index') }}" class="btn-secondary" style="width:auto;">Omitir / Volver</a>
        </div>
    </form>
</div>
@endsection
