<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Convenio;
use App\Models\User;

class ConvenioPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('convenios.view');
    }

    public function view(User $user, Convenio $convenio): bool
    {
        return $user->hasPermission('convenios.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('convenios.create');
    }

    public function update(User $user, Convenio $convenio): bool
    {
        return $user->hasPermission('convenios.edit');
    }

    public function delete(User $user, Convenio $convenio): bool
    {
        return $user->hasPermission('convenios.delete');
    }
}
