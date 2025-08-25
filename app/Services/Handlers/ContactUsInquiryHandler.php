<?php

namespace App\Services\Handlers;

use App\Services\Contracts\InquiryHandlerInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactUsInquiryHandler implements InquiryHandlerInterface
{
    public function handle(array $data): void
    {
        Log::info('new inquiry:', ['form' => 'contact', 'data' => $data]);

        // wysyłka maila (tu "w próżnię")
        Mail::raw('New contact inquiry: ' . json_encode($data), function ($message) {
            $message->to('school@example.com')->subject('Contact Inquiry');
        });
    }
}
