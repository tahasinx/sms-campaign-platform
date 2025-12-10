<?php

namespace App\Policies;

use App\Models\SmsGateway;
use App\Models\User;

class SmsGatewayPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, SmsGateway $smsGateway): bool
    {
        return $user->id === $smsGateway->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, SmsGateway $smsGateway): bool
    {
        return $user->id === $smsGateway->user_id;
    }

    public function delete(User $user, SmsGateway $smsGateway): bool
    {
        return $user->id === $smsGateway->user_id;
    }
}
