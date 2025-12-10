<?php

namespace App\Policies;

use App\Models\TemplateGroup;
use App\Models\User;

class TemplateGroupPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, TemplateGroup $templateGroup): bool
    {
        return $user->id === $templateGroup->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, TemplateGroup $templateGroup): bool
    {
        return $user->id === $templateGroup->user_id;
    }

    public function delete(User $user, TemplateGroup $templateGroup): bool
    {
        return $user->id === $templateGroup->user_id;
    }
}
