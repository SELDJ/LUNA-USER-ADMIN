<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogger
{
    public static function log(?User $user, string $username, string $activity): void
    {
        ActivityLog::create([
            'user_id'  => $user?->id,
            'username' => $username,
            'activity' => $activity,
        ]);
    }
}
