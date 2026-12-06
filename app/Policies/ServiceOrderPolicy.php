<?php

namespace App\Policies;

use App\Models\ServiceOrder;
use App\Models\User;

class ServiceOrderPolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'technician'], true);
    }

    public function view(User $user, ServiceOrder $serviceOrder): bool
    {
        return $user->isAdmin() || $serviceOrder->technician_id === $user->id;
    }

    public function update(User $user, ServiceOrder $serviceOrder): bool
    {
        return $user->isAdmin() || $serviceOrder->technician_id === $user->id;
    }

    public function assign(User $user, ServiceOrder $serviceOrder): bool
    {
        return $user->isAdmin();
    }
}
