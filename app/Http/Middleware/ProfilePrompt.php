<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProfilePrompt
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            // Campos a recopilar, en orden de prioridad
            $requiredFields = [
                'nombre_nino','pronombre','colegio','grado','mascotas','color_favorito','comida_favorita','deporte_favorito','hobby_principal'
            ];

            // Si el usuario desactivó permanentemente el prompt no mostrar
            if ($user->profile_prompt_disabled) {
                view()->share('profileMissingFields', []);
                view()->share('showProfileModal', false);
                return $next($request);
            }

            // calcular campos faltantes
            $missingAll = [];
            foreach ($requiredFields as $field) {
                if (empty($user->{$field})) {
                    $missingAll[] = $field;
                }
            }

            // elegir entre 1 y 3 campos para mostrar ahora
            $nextFields = array_slice($missingAll, 0, 3);

            // backoff basado en contador
            $count = (int) $user->profile_prompt_shown_count;
            $last = $user->profile_prompt_last_shown_at ? Carbon::parse($user->profile_prompt_last_shown_at) : null;
            $now = Carbon::now();

            // Si no hay campos faltantes, ofrecer una sugerencia ligera
            $suggestUpdate = false;
            if (empty($missingAll)) {
                // mostrar la sugerencia solo la primera vez (count === 0)
                $suggestUpdate = $count === 0;
            }

            $shouldShow = false;
            if (!empty($nextFields)) {
                if ($count === 0) {
                    $shouldShow = true;
                } else {
                    $intervalDays = match (true) {
                        $count === 1 => 3,
                        $count === 2 => 7,
                        $count === 3 => 30,
                        default => 90,
                    };
                    $shouldShow = $last === null ? true : $last->diffInDays($now) >= $intervalDays;
                }
            }

            view()->share('profileMissingFields', $missingAll);
            view()->share('nextProfileFields', $nextFields);
            view()->share('suggestProfileUpdate', $suggestUpdate);
            view()->share('showProfileModal', ($shouldShow || $suggestUpdate) && !session('profile_prompt_dismissed'));
        }
        return $next($request);
    }
}
