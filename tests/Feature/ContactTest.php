<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Account\Repository\AccountRepository;
use App\Services\Contact\ContactMessage;
use App\Services\Log\ActivityLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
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

    public function test_visitor_message_is_validated_and_throttled(): void
    {
        $data = ['name' => 'Juan', 'contact' => '0917 123 4567', 'message' => 'Hello'];

        $this->post('/contact', [...$data, 'contact' => 'abc'])->assertSessionHasErrors('contact');
        $this->post('/contact', $data)->assertSessionHasNoErrors();
        $this->post('/contact', [...$data, 'contact' => 'juan@test.com'])->assertSessionHasNoErrors();
        $this->post('/contact', $data)->assertTooManyRequests();

        $this->assertSame(2, ContactMessage::count());
    }

    public function test_only_staff_can_read_messages(): void
    {
        $message = ContactMessage::create(['name' => 'Juan', 'contact' => 'juan@test.com', 'message' => 'Hello']);

        $this->actingAs($this->account('resident'))->get('/messages')->assertForbidden();
        $this->actingAs($this->account('staff'))->get('/messages')->assertOk()
            ->assertInertia(fn ($page) => $page->component('Staff/Messages', false)->has('messages', 1));
        $this->post("/messages/{$message->id}/read");

        $this->assertNotNull($message->fresh()->read_at);
        $this->assertSame(["Read contact message #{$message->id}"], ActivityLog::pluck('action')->all());
    }
}
