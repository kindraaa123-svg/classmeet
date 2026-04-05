<?php

namespace App\Http\Middleware;

use App\Support\SidebarMenu;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSidebarAccess
{
    public function handle(Request $request, Closure $next, string $menuKey): Response
    {
        $user = $request->user();

        if (! SidebarMenu::canAccess($user, $menuKey)) {
            abort(403, 'Akses sidebar untuk halaman ini tidak diizinkan.');
        }

        return $next($request);
    }
}
