<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckScenarioAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        if($user):
            
            // Si la ruta tiene un parámetro de escenario, verificar acceso
            if ($scenario = $request->route('scenario')) {
                $hasAccess = $user->groups()
                ->whereHas('scenarios', function($query) use ($scenario) {
                    $query->where('scenarios.id', $scenario->id);
                })
                ->exists();
                
                if (!$hasAccess) {
                    return redirect()->route('scenarios.play-list')
                    ->with('error', 'No tienes acceso a este escenario.');
                }
            }
        endif;
        return $next($request);
    }
}