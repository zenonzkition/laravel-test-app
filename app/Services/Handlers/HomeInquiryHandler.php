<?php

namespace App\Services\Handlers;

use App\Services\Contracts\InquiryHandlerInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HomeInquiryHandler implements InquiryHandlerInterface
{
    public function handle(array $data): void
    {
        // log
        Log::info('new inquiry:', ['form' => 'home', 'data' => $data]);

        // CRM
        Http::timeout(10)->post('https://crm.example.com/api/inquiries', $data);
    }
}
