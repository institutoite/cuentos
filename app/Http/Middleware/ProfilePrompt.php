<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilePrompt
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $requiredFields = [
                'nombre_nino','pronombre','colegio','grado','mascotas','color_favorito','comida_favorita','deporte_favorito','hobby_principal'
            ];
            $missing = [];
            foreach ($requiredFields as $field) {
                if (empty($user->{$field})) {
                    $missing[] = $field;
                }
            }
            $showModal = !empty($missing) && !session('profile_prompt_dismissed');
            view()->share('profileMissingFields', $missing);
            view()->share('showProfileModal', $showModal);
        }
        return $next($request);
    }
}
