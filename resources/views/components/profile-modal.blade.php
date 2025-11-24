@if(isset($showProfileModal) && $showProfileModal)
<div id="profile-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white w-full max-w-xl rounded shadow p-6 relative">
        <h2 class="text-xl font-bold mb-2">Completa tu perfil</h2>
        <p class="text-sm text-gray-600 mb-4">Estos datos hacen tus cuentos más personalizados. Puedes omitir cualquier campo.</p>
        <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            @php($user = Auth::user())
            @foreach(['nombre_nino'=>'Nombre','pronombre'=>'Pronombre','colegio'=>'Colegio','grado'=>'Grado / Curso','mascotas'=>'Mascotas (coma)','color_favorito'=>'Color favorito','comida_favorita'=>'Comida favorita','deporte_favorito'=>'Deporte favorito','hobby_principal'=>'Hobby principal'] as $field=>$label)
                <div>
                    <label class="text-xs font-semibold">{{ $label }}</label>
                    <input name="{{ $field }}" value="{{ old($field, $user->$field) }}" class="border p-2 w-full text-sm" />
                </div>
            @endforeach
            <div class="flex gap-2 pt-2">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
                <form method="post" action="{{ route('profile.dismiss') }}">@csrf<button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded">Omitir</button></form>
            </div>
        </form>
        <button onclick="document.getElementById('profile-modal').remove();" class="absolute top-2 right-2 text-gray-500">✕</button>
    </div>
</div>
@endif