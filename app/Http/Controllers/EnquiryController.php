<?php

namespace App\Http\Controllers;

use App\Mail\EnquiryConfirmation;
use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: real visitors never see or fill the "website" field.
        if (filled($request->input('website'))) {
            return $this->done($request);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'area' => ['required', Rule::in(config('sailthrough.areas'))],
            'area_other' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:4000'],
            'source' => ['nullable', 'string', 'max:190'],
        ]);

        $enquiry = Enquiry::create($data);

        // The enquiry is saved, so a mail failure must not lose it or show the visitor an error.
        try {
            Mail::to(config('sailthrough.enquiry_to'))->send(new EnquiryReceived($enquiry));
        } catch (\Throwable $e) {
            Log::error('Enquiry email failed', ['enquiry' => $enquiry->id, 'error' => $e->getMessage()]);
        }

        try {
            Mail::to($enquiry->email)->send(new EnquiryConfirmation($enquiry));
        } catch (\Throwable $e) {
            Log::error('Enquiry confirmation email failed', ['enquiry' => $enquiry->id, 'error' => $e->getMessage()]);
        }

        return $this->done($request);
    }

    private function done(Request $request)
    {
        return $request->expectsJson()
            ? response()->json(['ok' => true], 201)
            : redirect('/thank-you/');
    }
}
