<?php

declare(strict_types=1);

namespace App\Support\Tenant;

use RuntimeException;

class CurrentTenant
{
    private ?int $tenantId = null;

    public function set(int $tenantId): void
    {
        $this->tenantId = $tenantId;
    }

    public function clear(): void
    {
        $this->tenantId = null;
    }

    public function has(): bool
    {
        return $this->tenantId !== null;
    }

    public function id(): int
    {
        if ($this->tenantId === null) {
            throw new RuntimeException('Tenant context is not set.');
        }

        return $this->tenantId;
    }
}
