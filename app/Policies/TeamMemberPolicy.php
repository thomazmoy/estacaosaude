<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TeamMember;
use App\Models\User;

class TeamMemberPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('team.view');
    }

    public function view(User $user, TeamMember $teamMember): bool
    {
        return $user->hasPermission('team.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('team.create');
    }

    public function update(User $user, TeamMember $teamMember): bool
    {
        return $user->hasPermission('team.edit');
    }

    public function delete(User $user, TeamMember $teamMember): bool
    {
        return $user->hasPermission('team.delete');
    }
}
