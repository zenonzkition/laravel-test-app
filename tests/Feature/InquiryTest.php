<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Event;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;
use Illuminate\Http\Client\Request;

class InquiryTest extends TestCase
{
    public function test_home_inquiry_sends_to_crm_and_logs()
    {
        Http::fake();
        Log::spy();

        $response = $this->post('/inquiry/home', [
            'first_name' => 'John',
            'last_name'  => 'Doe',
            'email'      => 'john@example.com',
            'phone'      => '123456',
            'program'    => 'IT',
            'campus'     => 'NY',
        ]);

        $response->assertRedirect();

        Http::assertSent(fn (Request $request) =>
            $request->method() === 'POST'
            && $request->url() === 'https://crm.example.com/api/inquiries'
        );

        Log::shouldHaveReceived('info')->once();
    }

    public function test_contact_inquiry_sends_email_and_logs()
    {
        Event::fake([MessageSending::class, MessageSent::class]);
        Log::spy();

        $this->post('/inquiry/contact', [
            'first_name' => 'Jane',
            'last_name'  => 'Smith',
            'email'      => 'jane@example.com',
            'phone'      => '987654',
            'message'    => 'Hello',
        ])->assertRedirect();
        
        Event::assertDispatched(MessageSending::class);
        Log::shouldHaveReceived('info')->once();
    }

    public function test_program_inquiry_sends_email_and_crm_and_logs()
    {
        Http::fake();
        Event::fake([MessageSending::class, MessageSent::class]);
        Log::spy();

        $this->post('/inquiry/program', [
            'first_name'    => 'Max',
            'last_name'     => 'Payne',
            'email'         => 'max@example.com',
            'phone'         => '555-000',
            'program'       => 'Security',
            'campus'        => 'LA',
            'date_of_birth' => '1990-01-01',
        ])->assertRedirect();

        Event::assertDispatched(MessageSending::class);

        Http::assertSent(fn (Request $request) =>
            $request->method() === 'POST'
            && $request->url() === 'https://crm.example.com/api/inquiries'
            && $request->data()['first_name'] === 'Max'
        );

        Log::shouldHaveReceived('info')->once();
    }
}
