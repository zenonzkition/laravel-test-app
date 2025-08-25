<?php

namespace App\Services\Contracts;

interface InquiryHandlerInterface
{
    public function handle(array $data): void;
}
