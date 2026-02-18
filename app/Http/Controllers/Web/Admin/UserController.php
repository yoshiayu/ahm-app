<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        return response()->json([
            'data' => User::query()->orderByDesc('id')->paginate(20),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email:rfc',
                Rule::unique('users', 'email')->where(fn ($query) => $query->where('tenant_id', $request->user()->tenant_id)->whereNull('deleted_at')),
            ],
            'password' => ['required', 'string', 'min:12'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_STAFF])],
        ]);

        $user = DB::transaction(function () use ($validated, $request): User {
            $created = User::create($validated + [
                'tenant_id' => $request->user()->tenant_id,
                'is_active' => true,
            ]);

            $this->auditLogService->record(
                actor: $request->user(),
                action: 'create',
                target: $created,
                before: null,
                after: $created->toArray(),
            );

            return $created;
        });

        return response()->json(['data' => $user], 201);
    }

    public function updateStatus(Request $request, User $user): JsonResponse
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $user, $validated): void {
            $before = $user->toArray();
            $user->is_active = (bool) $validated['is_active'];
            $user->save();

            $this->auditLogService->record(
                actor: $request->user(),
                action: 'status-change',
                target: $user,
                before: $before,
                after: $user->toArray(),
            );
        });

        return response()->json(['data' => $user]);
    }
}
