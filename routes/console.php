<?php

use App\Services\Account\Repository\AccountRepository;
use Illuminate\Support\Facades\Artisan;

Artisan::command('account:create {role}', function (AccountRepository $accounts) {
    $role = $this->argument('role');

    if (in_array($role, ['admin', 'staff'])) {
        $accounts->create([
            'name' => $this->ask('Name'),
            'email' => $this->ask('Email'),
            'password' => $this->secret('Password'),
        ], $role);
        $this->info('Account created');
    } else {
        $this->error('Role must be admin or staff');
    }
});
