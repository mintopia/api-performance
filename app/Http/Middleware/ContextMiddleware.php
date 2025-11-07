<?php

namespace App\Http\Middleware;

use App\ApiProxy\ContextHandler;
use App\Platform1\AuthService;
use App\Platform1\Client;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ContextMiddleware
{
    public function __construct(protected ContextHandler $contextHandler)
    {

    }
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get context from cache/fast storage
        $info = Cache::get('context.foobar', (object)[
            'backend' => 'platform1',
            'account' => '12345',
            'secret' => 'foobar1234',
        ]);

        // Now attempt to do a hash
        $timestamp = CarbonImmutable::now()->getTimestamp();
        hash_hmac('sha1', $timestamp, $info->secret);

        // Now set our context
        $this->contextHandler->setupContext($info);

        return $next($request);
    }
}
