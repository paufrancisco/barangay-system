<?php

namespace App\Services\Account\Repository;

use App\Models\User;

class AccountRepository
{
    public function create(array $data, string $role = 'resident'): User
    {
        $user = new User($data);
        $user->role = $role;
        $user->save();

        return $user;
    }
}
