<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyFlaskSecret
{
    public function handle(Request $request, Closure $next)
    {
        $configured = (string) config('services.flask.webhook_secret');
        $provided = (string) ($request->header('X-Webhook-Secret') ?: $request->input('secret'));

        if ($configured === '' || $provided === '') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $secrets = array_values(array_filter(array_map('trim', explode(',', $configured)), static function ($s) {
            return $s !== '';
        }));

        foreach ($secrets as $expected) {
            if (hash_equals($expected, $provided)) {
                return $next($request);
            }
        }

        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
}
