<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ScheduleException;
use App\Models\User;

class ScheduleExceptionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('schedule.view');
    }

    public function view(User $user, ScheduleException $scheduleException): bool
    {
        return $user->hasPermission('schedule.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('schedule.create');
    }

    public function update(User $user, ScheduleException $scheduleException): bool
    {
        return $user->hasPermission('schedule.edit');
    }

    public function delete(User $user, ScheduleException $scheduleException): bool
    {
        return $user->hasPermission('schedule.delete');
    }
}
