<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** HTTP Basic auth for /admin/* against ADMIN_USER / ADMIN_PASSWORD_HASH from .env. No hash = 404. */
class AdminBasicAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $hash = (string) config('site.admin_password_hash');
        abort_if($hash === '', 404);

        $ok = hash_equals((string) config('site.admin_user'), (string) $request->getUser())
            && password_verify((string) $request->getPassword(), $hash);

        if (! $ok) {
            sleep(1);

            return response('Auth required', 401, ['WWW-Authenticate' => 'Basic realm="Merit Kvars leads"']);
        }

        return $next($request);
    }
}
