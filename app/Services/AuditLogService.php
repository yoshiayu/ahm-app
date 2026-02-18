<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuditLogService
{
    public function __construct(private readonly Request $request)
    {
    }

    public function record(
        User $actor,
        string $action,
        Model|string $target,
        ?array $before,
        ?array $after
    ): AuditLog {
        $targetType = is_string($target) ? $target : $target::class;
        $targetId = is_string($target) ? null : (string) $target->getKey();

        return AuditLog::create([
            'tenant_id' => $actor->tenant_id,
            'actor_user_id' => $actor->id,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'before_json' => $before,
            'after_json' => $after,
            'ip_address' => $this->request->ip(),
            'user_agent' => Str::limit((string) $this->request->userAgent(), 512, ''),
            'request_id' => (string) ($this->request->headers->get('X-Request-Id') ?? Str::uuid()),
            'created_at' => now(),
        ]);
    }
}
