<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Account\Repository\AccountRepository;
use App\Services\Blotter\Blotter;
use App\Services\Document\DocumentRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BarangayFlowTest extends TestCase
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
        Storage::fake('s3');
    }

    private function account(string $role): User
    {
        return app(AccountRepository::class)->create(['name' => $role, 'email' => "$role@test.com", 'password' => 'password123'], $role);
    }

    private function resident(): User
    {
        $this->post('/register', [
            'name' => 'Juan', 'email' => 'juan@test.com', 'contact_number' => '09170000000', 'address' => 'Salitran IV',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect('/dashboard');

        return User::where('email', 'juan@test.com')->first();
    }

    public function test_document_request_flow(): void
    {
        $resident = $this->resident();
        $staff = $this->account('staff');

        $this->post('/requests', ['type' => 'Barangay Clearance', 'purpose' => 'Work'])->assertForbidden();
        $this->post('/verification', ['valid_id' => UploadedFile::fake()->image('id.jpg')])->assertSessionHasNoErrors();
        $this->actingAs($staff)->post("/residents/{$resident->id}/approve");
        $this->assertNotNull($resident->fresh()->verified_at);

        $this->actingAs($resident->fresh())->post('/requests', ['type' => 'Barangay Clearance', 'purpose' => 'Work']);
        $id = DocumentRequest::first()->id;

        $this->actingAs($staff)->post("/documents/$id/release")->assertStatus(422);
        $this->post("/documents/$id/set_fee", ['fee' => 50]);
        $this->actingAs($resident->fresh())->post("/requests/$id/pay", ['gcash_ref' => '1234567890123', 'receipt' => UploadedFile::fake()->image('receipt.jpg')]);
        $this->actingAs($staff);
        foreach (['paid', 'ready', 'release'] as $action) {
            $this->post("/documents/$id/$action");
        }

        $this->assertSame('Released', DocumentRequest::first()->status);
    }

    public function test_blotter_flow(): void
    {
        $resident = $this->resident();
        $resident->forceFill(['verified_at' => now()])->save();

        $this->actingAs($resident)->post('/blotter', ['respondent' => 'Pedro', 'incident_date' => now('Asia/Manila')->toDateString(), 'location' => 'Purok 1', 'details' => 'Noise']);
        $id = Blotter::first()->id;

        $this->actingAs($this->account('staff'));
        $this->post("/blotter-cases/$id", ['status' => 'Under Review']);
        $this->post("/blotter-cases/$id", ['status' => 'Scheduled for Hearing', 'hearing_at' => now('Asia/Manila')->addDay()->format('Y-m-d\TH:i')]);
        $this->post("/blotter-cases/$id", ['status' => 'Settled', 'remarks' => 'Agreed']);

        $this->assertSame('Settled', Blotter::first()->status);
    }

    public function test_roles_are_restricted(): void
    {
        $this->actingAs($this->resident())->get('/staff')->assertForbidden();
        $this->get('/documents')->assertForbidden();
        $this->actingAs($this->account('staff'))->get('/staff')->assertForbidden();
        $this->actingAs($this->account('admin'))->get('/staff')->assertOk();
    }
}
