<?php
namespace App\Http\Middleware;

use Closure;

class DeprecateV1
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        return $response->header('Deprecation', 'true')
                        ->header('Sunset', '2027-01-01')
                        ->header('Warning', 'API v1 is deprecated. Use v2.');
    }
}
?>