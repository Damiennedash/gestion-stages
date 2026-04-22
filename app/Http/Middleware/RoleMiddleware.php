<?php
// app/Http/Middleware/RoleMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->actif === false) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Votre compte a été désactivé. Contactez l\'administration.']);
        }

        if (!in_array($user->role, $roles)) {
            $dashboards = [
                'admin'      => 'admin.dashboard',
                'etudiant'   => 'etudiant.dashboard',
                'tuteur'     => 'tuteur.dashboard',
                'entreprise' => 'entreprise.dashboard',
            ];
            $route = $dashboards[$user->role] ?? null;
            if ($route) {
                return redirect()->route($route)
                    ->with('error', 'Cette page est réservée à un autre espace. Vous avez été redirigé vers votre tableau de bord.');
            }
            abort(403, 'Accès non autorisé.');
        }

        return $next($request);
    }
}
