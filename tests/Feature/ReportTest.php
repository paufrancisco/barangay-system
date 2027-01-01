<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Account\Repository\AccountRepository;
use App\Services\Document\DocumentRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class ReportTest extends TestCase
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

    public function test_admin_sees_totals(): void
    {
        $admin = $this->account('admin');
        foreach (['Released' => 50, 'Processing' => 30, 'For Payment' => 100] as $status => $fee) {
            DocumentRequest::create(['user_id' => $admin->id, 'type' => 'Barangay Clearance', 'purpose' => 'Work', 'reference' => $status, 'status' => $status, 'fee' => $fee]);
        }

        $this->actingAs($admin)->get('/reports')->assertInertia(
            fn (AssertableInertia $page) => $page->component('Admin/Reports', false)
                ->where('collected', fn ($total) => (float) $total === 80.0)
                ->where('documents.Released', 1)
        );
    }

    public function test_staff_cannot_access_reports(): void
    {
        $this->actingAs($this->account('staff'))->get('/reports')->assertForbidden();
    }
}
