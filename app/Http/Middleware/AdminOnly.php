<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * Only allow authenticated users with is_admin = true.
     * Redirect everyone else to the admin login page.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return redirect()->route('admin.login')
                ->with('error', 'You must be logged in as an administrator.');
        }

        return $next($request);
    }
}
