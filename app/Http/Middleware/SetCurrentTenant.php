<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\Tenant\CurrentTenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentTenant
{
    public function __construct(private readonly CurrentTenant $currentTenant)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() !== null) {
            $this->currentTenant->set((int) $request->user()->tenant_id);
        }

        return $next($request);
    }
}
