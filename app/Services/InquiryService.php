<?php

namespace App\Services;

use App\Services\Handlers\ContactUsInquiryHandler;
use App\Services\Handlers\HomeInquiryHandler;
use App\Services\Handlers\ProgramInquiryHandler;
use InvalidArgumentException;

class InquiryService
{
    public function __construct(
        private HomeInquiryHandler $homeHandler,
        private ContactUsInquiryHandler $contactHandler,
        private ProgramInquiryHandler $programHandler
    ) {}

    public function handle(string $type, array $data): void
    {
        $handler = match ($type) {
            'home' => $this->homeHandler,
            'contact' => $this->contactHandler,
            'program' => $this->programHandler,
            default => throw new InvalidArgumentException("Unknown form type: $type"),
        };

        $handler->handle($data);
    }
}
