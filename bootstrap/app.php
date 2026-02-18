<?php

declare(strict_types=1);

use App\Exceptions\DomainRuleException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Middleware aliases/groups can be configured here if needed.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (DomainRuleException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => [
                        'code' => 'DOMAIN_RULE_VIOLATION',
                        'message' => $e->getMessage(),
                    ],
                ], 422);
            }
        });

        $exceptions->render(function (AuthorizationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => [
                        'code' => 'FORBIDDEN',
                        'message' => 'この操作は許可されていません。',
                    ],
                ], 403);
            }
        });

        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => [
                        'code' => 'VALIDATION_ERROR',
                        'message' => '入力値が不正です。',
                        'details' => $e->errors(),
                    ],
                ], 422);
            }
        });
    })
    ->create();
