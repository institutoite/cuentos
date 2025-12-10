@extends('layouts.app')
@section('title','Generar Cuento')
@section('content')
<div class="card" style="max-width:680px;margin:0 auto;">
    <h1 style="font-size:2rem;font-weight:700;color:var(--color-secondary);margin:0 0 1.5rem;text-align:center;text-shadow:3px 3px 0 rgba(38,186,165,0.2);">✨ Crear Tu Cuento Mágico ✨</h1>
    <form id="story-generate-form" method="post" action="{{ route('stories.generate') }}">@csrf
        <div class="form-group">
            <label for="genre">Género</label>
            <select id="genre" name="genre" required style="width:100%;padding:.9rem 1rem;border:3px solid var(--color-primary);border-radius:15px;background:#fff;font-size:1.05rem;font-weight:600;color:var(--color-secondary);">
                <option value="aventura">🗺️ Aventura</option>ion>
                <option value="fantasia">🧙 Fantasía</option>
                <option value="comedia">😄 Comedia</option>
                <option value="ciencia ficción">🚀 Ciencia ficción</option>
                <option value="misterio">🔍 Misterio</option>
                <option value="terror">👻 Terror</option>
            </select>
        </div>
        <div class="form-group">
            <label for="tone">Tono</label>
            <select id="tone" name="tone" required style="width:100%;padding:.9rem 1rem;border:3px solid var(--color-secondary);border-radius:15px;background:#fff;font-size:1.05rem;font-weight:600;color:var(--color-secondary);">
                <option value="divertido">😂 Divertido</option>
                <option value="tierno">💕 Tierno</option>
                <option value="educativo">📚 Educativo</option>
                <option value="motivador">💪 Motivador</option>
                <option value="misterioso">🤔 Misterioso</option>
            </select>
        </div>
        <div class="form-group">
            <label for="length">Duración</label>
            @php($isPro = Auth::check() && Auth::user()->is_pro)
            <select id="length" name="length" required style="width:100%;padding:.9rem 1rem;border:3px solid var(--color-primary);border-radius:15px;background:#fff;font-size:1.05rem;font-weight:600;color:var(--color-secondary);">
                <option value="microcuento" data-pro="0">Microcuento (gratis)</option>
                <option value="muycorto" data-pro="0">Muy corto (gratis)</option>
                <option value="corto" data-pro="1">Corto (Pro)</option>
                <option value="mediano" data-pro="1">Mediano (Pro)</option>
                <option value="largo" data-pro="1">Largo (Pro)</option>
                <option value="larguisimo" data-pro="1">Larguísimo (Pro)</option>
            </select>
            <p id="pro-warning" style="display:none;color:#b32424;font-size:.9rem;margin-top:.4rem;">Esta opción requiere cuenta Pro. <a href="#">Actualizar</a></p>
        </div>

        <div class="form-group" id="crypto-group" style="display:none;">
            <label for="crypto_uri">URI / Dirección cripto (para QR) - Pro</label>
            <input id="crypto_uri" name="crypto_uri" placeholder="e.g. bitcoin:bc1... or ethereum:0x..." style="width:100%;padding:.6rem;border:1px solid var(--color-border);border-radius:8px;" />
            <label style="display:block;margin-top:.4rem;font-size:.85rem;"><input type="checkbox" name="include_qr" value="1" /> Incluir QR en el cuento (Pro)</label>
        </div>

        <div class="form-group" style="display:flex;gap:.6rem;align-items:center;">
            <label style="margin:0;">PDF listo para imprimir</label>
            <label style="margin-left:auto;font-size:.9rem;"><input type="checkbox" id="generate_pdf" name="generate_pdf" value="1" /> Generar PDF (Pro)</label>
        </div>
        <div class="form-group" style="display:flex;gap:.6rem;align-items:center;">
            <label style="margin:0;">Generar imagen para el cuento</label>
            <label style="margin-left:auto;font-size:.9rem;"><input type="checkbox" id="generate_image" name="generate_image" value="1" /> Generar imagen (Pro)</label>
        </div>
        <button class="btn-primary" type="submit" style="width:100%;padding:1rem;font-size:1.2rem;font-weight:700;background:var(--color-primary);color:#fff;border:none;border-radius:20px;cursor:pointer;transition:all 0.3s;box-shadow:0 6px 15px rgba(38,186,165,0.4);margin-top:1rem;">🎨 Generar Mi Cuento Ahora 🎨</button>
    </form>
    <div id="generate-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:9999;align-items:center;justify-content:center;">
        <div style="background:#fff;padding:1.2rem 1.4rem;border-radius:12px;display:flex;gap:1rem;align-items:center;min-width:260px;">
            <div style="width:36px;height:36px;border-radius:50%;border:4px solid rgba(0,0,0,0.08);border-top-color:var(--color-primary);animation:spin 1s linear infinite;"></div>
            <div>
                <div style="font-weight:700;color:#21353a;">Generando cuento...</div>
                <div style="font-size:.9rem;color:#456;">Esto puede tardar algunos segundos. No cierres esta ventana.</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const isPro = {{ Auth::check() && Auth::user()->is_pro ? 'true' : 'false' }};
    const lengthSelect = document.getElementById('length');
    const proWarning = document.getElementById('pro-warning');
    const cryptoGroup = document.getElementById('crypto-group');
    const generatePdf = document.getElementById('generate_pdf');
    const generateImage = document.getElementById('generate_image');

    function updateUI(){
        const opt = lengthSelect.options[lengthSelect.selectedIndex];
        const requiresPro = opt.getAttribute('data-pro') === '1';
        if (requiresPro && !isPro) {
            proWarning.style.display = 'block';
        } else {
            proWarning.style.display = 'none';
        }
        // show crypto/group only for pro lengths
        cryptoGroup.style.display = (requiresPro ? 'block' : 'none');
        if (!isPro) {
            // disable PDF and image checkbox if not pro
            if (generatePdf) { generatePdf.checked = false; generatePdf.disabled = true; }
            if (generateImage) { generateImage.checked = false; generateImage.disabled = true; }
        }
    }
    lengthSelect.addEventListener('change', updateUI);
    updateUI();
})();
</script>
<style>
@keyframes spin {to {transform:rotate(360deg);}}
</style>

<script>
document.getElementById('story-generate-form').addEventListener('submit', function(e){
    // show overlay spinner
    var overlay = document.getElementById('generate-overlay');
    if (overlay) {
        overlay.style.display = 'flex';
    }
    // disable submit to avoid double submits
    var btn = this.querySelector('button[type="submit"]');
    if (btn) { btn.disabled = true; btn.style.opacity = '0.7'; }
});
</script>
@endpush
