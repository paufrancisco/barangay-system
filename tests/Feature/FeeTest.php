<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Account\Repository\AccountRepository;
use App\Services\Document\DocumentFee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class FeeTest extends TestCase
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

    public function test_admin_manages_fees_and_staff_receives_them(): void
    {
        $this->actingAs($this->account('admin'))->get('/fees')->assertOk();
        $this->post('/fees', ['fees' => ['Barangay Clearance' => 50, 'Business Clearance' => null]])->assertSessionHasNoErrors();

        $this->assertEquals(50, DocumentFee::where('type', 'Barangay Clearance')->value('amount'));
        $this->assertSame(1, DocumentFee::count());

        $this->actingAs($this->account('staff'))->get('/documents')->assertInertia(
            fn (AssertableInertia $page) => $page->component('Staff/Documents', false)->where('fees.Barangay Clearance', fn ($amount) => (float) $amount === 50.0)
        );
    }

    public function test_fee_can_be_cleared_and_invalid_input_is_rejected(): void
    {
        $this->actingAs($this->account('admin'))->post('/fees', ['fees' => ['Barangay Clearance' => 50]]);
        $this->post('/fees', ['fees' => ['Barangay Clearance' => -1]])->assertSessionHasErrors();
        $this->post('/fees', ['fees' => ['Fake Type' => 10]])->assertSessionHasErrors('fees');
        $this->post('/fees', ['fees' => ['Barangay Clearance' => null]])->assertSessionHasNoErrors();

        $this->assertSame(0, DocumentFee::count());
    }

    public function test_only_admin_can_access_fees(): void
    {
        $this->actingAs($this->account('staff'))->get('/fees')->assertForbidden();
        $this->post('/fees', ['fees' => ['Barangay Clearance' => 1]])->assertForbidden();
        $this->actingAs($this->account('resident'))->get('/fees')->assertForbidden();
    }
}
