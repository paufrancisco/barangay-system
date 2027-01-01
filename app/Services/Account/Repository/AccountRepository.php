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

    public function staff()
    {
        return User::where('role', 'staff')->orderBy('name')->get(['id', 'name', 'email']);
    }

    public function deleteStaff(int $id): void
    {
        User::where('role', 'staff')->findOrFail($id)->delete();
    }
}
