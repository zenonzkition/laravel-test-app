<?php

namespace App\Services\Handlers;

use App\Services\Contracts\InquiryHandlerInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProgramInquiryHandler implements InquiryHandlerInterface
{
    public function handle(array $data): void
    {
        Log::info('new inquiry:', ['form' => 'program', 'data' => $data]);

        // Mail
        Mail::raw('New program inquiry: ' . json_encode($data), function ($message) {
            $message->to('school@example.com')->subject('Program Inquiry');
        });

        // CRM
        Http::timeout(10)->post('https://crm.example.com/api/inquiries', $data);
    }
}
