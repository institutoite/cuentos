@if(isset($showProfileModal) && $showProfileModal)
<div id="profile-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white w-full max-w-xl rounded shadow p-6 relative">
        <h2 class="text-xl font-bold mb-2" style="color: rgb(38,186,165);">Completa tu perfil</h2>
        <p class="text-sm text-gray-600 mb-4">Estos datos hacen tus cuentos más personalizados. Puedes omitir cualquier campo.</p>
        @php($user = Auth::user())
        @if(!empty($nextProfileFields) && count($nextProfileFields) > 0)
            <form id="profile-modal-form" method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="hidden" name="from_modal" value="1" />
                @foreach($nextProfileFields as $field)
                    @php(
                        $labels = [
                            'nombre_nino'=>'Nombre','pronombre'=>'Pronombre','colegio'=>'Colegio','grado'=>'Grado / Curso','mascotas'=>'Mascotas (coma)','color_favorito'=>'Color favorito','comida_favorita'=>'Comida favorita','deporte_favorito'=>'Deporte favorito','hobby_principal'=>'Hobby principal'
                        ])
                    <div>
                        <label class="text-xs font-semibold">{{ $labels[$field] ?? $field }}</label>
                        <input name="{{ $field }}" value="{{ old($field, $user->$field) }}" class="border p-2 w-full text-sm" />
                    </div>
                @endforeach
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="bg-[rgb(38,186,165)] text-white px-4 py-2 rounded">Guardar</button>
                    <button id="profile-omit-btn" type="button" class="bg-[rgb(55,95,122)] text-white px-4 py-2 rounded">Omitir</button>
                    <button id="profile-omit-permanent" type="button" class="bg-gray-500 text-white px-4 py-2 rounded">Omitir siempre</button>
                </div>
            </form>
        @elseif(!empty($suggestProfileUpdate))
            <div class="space-y-4">
                <p class="text-sm">Tu perfil ya está completo, pero puedes mejorar la personalización actualizando algunos detalles o revisando tus preferencias.</p>
                <div class="flex gap-2">
                    <a href="{{ route('profile.edit') }}" class="inline-block bg-[rgb(38,186,165)] text-white px-4 py-2 rounded">Editar perfil</a>
                    <button id="profile-omit-permanent" type="button" class="bg-gray-500 text-white px-4 py-2 rounded">Omitir siempre</button>
                    <button id="profile-omit-btn" type="button" class="bg-[rgb(55,95,122)] text-white px-4 py-2 rounded">Cerrar</button>
                </div>
            </div>
        @endif
        <button id="profile-modal-close" class="absolute top-2 right-2 text-gray-500">✕</button>
    </div>
</div>

<script>
document.getElementById('profile-modal-close').addEventListener('click', function(){
    // mark as seen when user closes without action
    var overlay = document.getElementById('profile-modal-overlay');
    if (overlay) overlay.style.display = 'flex';
    fetch('{{ route('profile.prompt.seen') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })
        .then(function(){ document.getElementById('profile-modal').remove(); })
        .catch(function(){ document.getElementById('profile-modal').remove(); })
        .finally(function(){ if (overlay) overlay.style.display = 'none'; });
});

document.getElementById('profile-omit-btn').addEventListener('click', function(){
    // temporary omit: show spinner, call API, then close
    var overlay = document.getElementById('profile-modal-overlay');
    if (overlay) overlay.style.display = 'flex';
    fetch('{{ route('profile.prompt.seen') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })
        .then(function(){ document.getElementById('profile-modal').remove(); })
        .catch(function(){ document.getElementById('profile-modal').remove(); })
        .finally(function(){ if (overlay) overlay.style.display = 'none'; });
});

document.getElementById('profile-omit-permanent').addEventListener('click', function(){
    var overlay = document.getElementById('profile-modal-overlay');
    if (overlay) overlay.style.display = 'flex';
    fetch('{{ route('profile.dismiss.permanent') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }})
        .then(function(){ document.getElementById('profile-modal').remove(); })
        .catch(function(){ document.getElementById('profile-modal').remove(); })
        .finally(function(){ if (overlay) overlay.style.display = 'none'; });
});
</script>
<style>
@keyframes spin { to { transform: rotate(360deg); } }
#profile-modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:99999; align-items:center; justify-content:center; }
#profile-modal-overlay .box { background:#fff; padding:1rem 1.2rem; border-radius:10px; display:flex; gap:1rem; align-items:center; }
#profile-modal-overlay .spinner { width:32px; height:32px; border-radius:50%; border:4px solid rgba(0,0,0,0.08); border-top-color:var(--color-primary); animation:spin 1s linear infinite; }
</style>

<div id="profile-modal-overlay">
    <div class="box">
        <div class="spinner"></div>
        <div>
            <div style="font-weight:700;color:#21353a;">Procesando...</div>
            <div style="font-size:.9rem;color:#456;">Por favor espera un momento.</div>
        </div>
    </div>
</div>
@endif