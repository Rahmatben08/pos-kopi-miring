<?php

namespace App\Traits;

use App\Observers\AuditLogObserver;

trait Auditable
{
    public static function bootAuditable()
    {
        static::observe(AuditLogObserver::class);
    }
}
