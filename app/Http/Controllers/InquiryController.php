<?php

namespace App\Http\Controllers;

use App\Services\InquiryService;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function __construct(private InquiryService $inquiryService) {}

    public function store(Request $request, string $type)
    {
        $data = $request->all();

        $this->inquiryService->handle($type, $data);

        return redirect()->back()->with('status', 'Inquiry sent successfully!');
    }
}
