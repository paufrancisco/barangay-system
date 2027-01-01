<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Account\Repository\AccountRepository;
use App\Services\Log\ActivityLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase()
    {
        if (config('database.default') !== 'sqlite') {
            $this->fail('Tests must run on SQLite only.');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function account(string $role): User
    {
        return app(AccountRepository::class)->create(['name' => $role, 'email' => "$role@test.com", 'password' => 'password123'], $role);
    }

    public function test_only_successful_actions_are_logged(): void
    {
        $this->actingAs($this->account('admin'))->post('/fees', ['fees' => ['Barangay Clearance' => 50]]);
        $this->post('/fees', ['fees' => ['Barangay Clearance' => -1]]);

        $this->assertSame(['Updated document fees'], ActivityLog::pluck('action')->all());
        $this->get('/logs')->assertOk();
    }

    public function test_staff_cannot_view_logs(): void
    {
        $this->actingAs($this->account('staff'))->get('/logs')->assertForbidden();
    }
}
