<?php

namespace CafaliCom\LaravelOpenpay\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class VerifyWebhookSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = config('openpay.webhook_user');
        $password = config('openpay.webhook_password');

        // If no webhook credentials are configured, skip verification
        if (! $user && ! $password) {
            return $next($request);
        }

        // OpenPay uses HTTP Basic Auth for webhook verification
        $requestUser = $request->getUser();
        $requestPassword = $request->getPassword();

        if (! $requestUser || ! $requestPassword) {
            throw new AccessDeniedHttpException('Missing webhook credentials.');
        }

        if (! hash_equals($user ?? '', $requestUser) || ! hash_equals($password ?? '', $requestPassword)) {
            throw new AccessDeniedHttpException('Invalid webhook credentials.');
        }

        return $next($request);
    }
}
