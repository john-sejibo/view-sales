<?php

namespace App\Traits;

use App\Models\AuditLog;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(fn ($m) => AuditLog::record('created', $m, null, $m->auditSnapshot($m->getAttributes())));

        static::updated(function ($m) {
            $changes = $m->auditSnapshot($m->getChanges());
            unset($changes['updated_at'], $changes['stock_qty']); // stock is tracked in stock_movements
            if (! $changes) {
                return;
            }
            $old = array_intersect_key($m->getOriginal(), $changes);
            AuditLog::record('updated', $m, $old, $changes);
        });

        static::deleted(fn ($m) => AuditLog::record('deleted', $m, $m->auditSnapshot($m->getOriginal()), null));
    }

    public function auditSnapshot(array $attributes): array
    {
        return array_diff_key($attributes, array_flip(['password', 'remember_token']));
    }
}
