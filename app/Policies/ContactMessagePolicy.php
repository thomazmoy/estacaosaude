<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ContactMessage;
use App\Models\User;

class ContactMessagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('contact_messages.view');
    }

    public function view(User $user, ContactMessage $contactMessage): bool
    {
        return $user->hasPermission('contact_messages.view');
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, ContactMessage $contactMessage): bool
    {
        return $user->hasPermission('contact_messages.edit');
    }

    public function delete(User $user, ContactMessage $contactMessage): bool
    {
        return $user->hasPermission('contact_messages.delete');
    }
}
