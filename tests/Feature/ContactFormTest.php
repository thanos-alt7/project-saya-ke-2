<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_form_is_saved_and_job_is_dispatched(): void
    {
        Queue::fake();

        $data = [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Pertanyaan Project',
            'message' => 'Saya ingin bertanya mengenai project Anda.',
        ];

        $response = $this->post('/contact', $data);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Pertanyaan Project',
        ]);

        Queue::assertPushed(SendContactNotification::class);
    }

    public function test_invalid_contact_form_is_rejected(): void
    {
        $data = [
            'name' => '',
            'email' => 'email-tidak-valid',
            'subject' => 'Pertanyaan',
            'message' => 'Pendek',
        ];

        $response = $this->post('/contact', $data);

        $response->assertSessionHasErrors([
            'name',
            'email',
            'message',
        ]);

        $this->assertDatabaseCount('contacts', 0);
    }
}
