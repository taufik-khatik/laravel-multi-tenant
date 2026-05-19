<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // --- Strategy 1: Subdomain resolution ---
        // URL: acme.app.com → subdomain = "acme"
        $host = $request->getHost();
        $parts = explode('.', $host);

        if (app()->environment('local')) {
            // Local development with .test domains (e.g. acme.test)
            $subdomain = count($parts) >= 2 ? $parts[0] : null;
        } else {
            // Production with real domains Assume format: subdomain.domain.tld (e.g. acme.myapp.com)
            $subdomain = count($parts) >= 3 ? $parts[0] : null;
        }

        // --- Strategy 2: Header-based (for APIs) ---
        // Uncomment this if using X-Tenant-Domain header instead:
        // $subdomain = $request->header('X-Tenant-Domain');

        if (!$subdomain) {
            return response()->json([
                'error' => 'Tenant not specified'
            ], Response::HTTP_BAD_REQUEST);
        }

        // Look up tenant in database
        $tenant = Tenant::findByDomain($subdomain);

        if (!$tenant) {
            return response()->json([
                'error' => 'Tenant not found or inactive'
            ], Response::HTTP_NOT_FOUND);
        }

        // Bind the resolved tenant into the service container.
        // Now any code can call app('tenant') to get it.
        app()->instance('tenant', $tenant);

        // Share with all views (useful if you have Blade views)
        view()->share('currentTenant', $tenant);

        return $next($request);
    }
}
