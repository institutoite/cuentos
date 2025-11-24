<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'nombre_nino' => ['nullable','string','max:120'],
            'fecha_nacimiento' => ['nullable','date'],
            'colegio' => ['nullable','string','max:150'],
            'grado' => ['nullable','string','max:100'],
            'mascotas' => ['nullable','string','max:250'],
            'telefono' => ['nullable','string','max:40'],
            'foto_perfil' => ['nullable','image'],
            'pais' => ['nullable','string','max:100'],
            'ciudad' => ['nullable','string','max:100'],
            'color_favorito' => ['nullable','string','max:50'],
            'comida_favorita' => ['nullable','string','max:100'],
            'deporte_favorito' => ['nullable','string','max:100'],
            'hobby_principal' => ['nullable','string','max:120'],
            'materia_favorita' => ['nullable','string','max:120'],
            'sueno_profesion' => ['nullable','string','max:150'],
            'idioma_nativo' => ['nullable','string','max:80'],
            'idiomas' => ['nullable','string','max:250'],
            'personaje_favorito' => ['nullable','string','max:120'],
            'libro_favorito' => ['nullable','string','max:150'],
            'animal_favorito' => ['nullable','string','max:120'],
            'pronombre' => ['nullable','string','max:15'],
        ]);

        if ($request->hasFile('foto_perfil')) {
            $path = $request->file('foto_perfil')->store('profiles','public');
            $data['foto_perfil'] = $path;
        }

        $user->update($data);

        // Si viene desde el modal, actualizar counters
        if ($request->input('from_modal')) {
            $user->profile_prompt_shown_count = ($user->profile_prompt_shown_count ?? 0) + 1;
            $user->profile_prompt_last_shown_at = Carbon::now();
            $user->save();
        }

        return redirect()->route('stories.index')->with('status','Perfil actualizado');
    }

    // Dismiss permanently via AJAX
    public function dismissPermanent(Request $request)
    {
        $user = Auth::user();
        $user->profile_prompt_disabled = true;
        $user->save();
        return response()->json(['ok' => true]);
    }

    // Mark prompt as seen (increment counter and update last_shown_at)
    public function promptSeen(Request $request)
    {
        $user = Auth::user();
        $user->profile_prompt_shown_count = ($user->profile_prompt_shown_count ?? 0) + 1;
        $user->profile_prompt_last_shown_at = Carbon::now();
        $user->save();
        return response()->json(['ok' => true]);
    }
}
