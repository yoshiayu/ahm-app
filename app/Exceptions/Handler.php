<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    public function register(): void
    {
        $this->renderable(function (DomainRuleException $e): JsonResponse {
            return response()->json([
                'error' => [
                    'code' => 'DOMAIN_RULE_VIOLATION',
                    'message' => $e->getMessage(),
                ],
            ], 422);
        });

        $this->renderable(function (AuthorizationException $e): JsonResponse {
            return response()->json([
                'error' => [
                    'code' => 'FORBIDDEN',
                    'message' => 'この操作は許可されていません。',
                ],
            ], 403);
        });

        $this->renderable(function (ValidationException $e): JsonResponse {
            return response()->json([
                'error' => [
                    'code' => 'VALIDATION_ERROR',
                    'message' => '入力値が不正です。',
                    'details' => $e->errors(),
                ],
            ], 422);
        });
    }

    public function report(Throwable $e): void
    {
        parent::report($e);
    }
}
