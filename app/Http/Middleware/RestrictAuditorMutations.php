<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RestrictAuditorMutations
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->hasRole('Auditor')) {
            $routeName = $request->route()?->getName() ?? '';
            $isMutationMethod = ! in_array($request->method(), ['GET', 'HEAD']);
            $isMutationRoute = Str::endsWith($routeName, [
                '.create',
                '.store',
                '.edit',
                '.update',
                '.destroy',
            ]);

            if ($isMutationMethod || $isMutationRoute) {
                abort(403, 'Auditors are not authorized to perform this action.');
            }
        }

        return $next($request);
    }
}
