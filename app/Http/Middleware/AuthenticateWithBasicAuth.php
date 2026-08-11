<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

/**
 * Stateless HTTP Basic Authentication.
 *
 * Laravel's own auth.basic middleware calls Guard::basic(), which logs the user
 * in through the session. The API middleware group has no session, so this uses
 * Guard::onceBasic() instead: credentials are checked against the users table
 * for this request only, and nothing is persisted between requests.
 */
class AuthenticateWithBasicAuth
{
    public function __construct(protected AuthFactory $auth) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     *
     * @throws UnauthorizedHttpException
     */
    public function handle(Request $request, Closure $next, ?string $guard = null, ?string $field = null): Response
    {
        // Throws a 401 carrying "WWW-Authenticate: Basic" when the credentials
        // are missing or wrong.
        $this->auth->guard($guard)->onceBasic($field ?: 'email');

        return $next($request);
    }
}
