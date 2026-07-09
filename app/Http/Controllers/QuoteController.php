<?php

namespace App\Http\Controllers;

use App\Mail\QuoteAdminNotification;
use App\Mail\QuoteConfirmationMail;
use App\Models\QuoteSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'coverage'          => ['nullable', 'array'],
            'coverage.*'        => ['string', 'max:100'],
            'full_name'         => ['nullable', 'string', 'max:255'],
            'dob'               => ['nullable', 'string', 'max:40'],
            'email'             => ['nullable', 'email', 'max:255', 'required_without:phone'],
            'phone'             => ['nullable', 'string', 'max:60', 'required_without:email'],
            'address'           => ['nullable', 'string', 'max:500'],
            'state'             => ['nullable', 'string', 'max:100'],
            'home_status'       => ['nullable', 'string', 'max:60'],
            'best_time'         => ['nullable', 'string', 'max:100'],
            'currently_insured' => ['nullable', 'string', 'max:20'],
            'current_carrier'   => ['nullable', 'string', 'max:255'],
            'drivers'           => ['nullable', 'string', 'max:5000'],
            'vehicles'          => ['nullable', 'string', 'max:5000'],
            'notes'             => ['nullable', 'string', 'max:5000'],
            'declarations'      => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp,heic', 'max:10240'],
        ], [
            'email.required_without' => 'Please add a phone or an email so Frank can reach you.',
            'phone.required_without' => 'Please add a phone or an email so Frank can reach you.',
        ]);

        // Store the declaration file privately (never publicly served).
        $path = null;
        $originalName = null;
        if ($request->hasFile('declarations')) {
            $file = $request->file('declarations');
            $originalName = $file->getClientOriginalName();
            $path = $file->store('declarations', 'local');
        }

        $submission = QuoteSubmission::create([
            'coverage'          => $data['coverage'] ?? [],
            'full_name'         => $data['full_name'] ?? null,
            'dob'               => $data['dob'] ?? null,
            'email'             => $data['email'] ?? null,
            'phone'             => $data['phone'] ?? null,
            'address'           => $data['address'] ?? null,
            'state'             => $data['state'] ?? 'Michigan',
            'home_status'       => $data['home_status'] ?? null,
            'best_time'         => $data['best_time'] ?? null,
            'currently_insured' => $data['currently_insured'] ?? null,
            'current_carrier'   => $data['current_carrier'] ?? null,
            'drivers'           => $data['drivers'] ?? null,
            'vehicles'          => $data['vehicles'] ?? null,
            'notes'             => $data['notes'] ?? null,
            'declaration_path'  => $path,
            'declaration_name'  => $originalName,
            'ip_address'        => $request->ip(),
            'user_agent'        => substr((string) $request->userAgent(), 0, 500),
        ]);

        // Notify Frank (always). Confirm to the submitter (only if they gave an email).
        // Email failures must never break the visitor's confirmation experience.
        try {
            Mail::to(config('frank.notify_email'))->send(new QuoteAdminNotification($submission));

            if ($submission->email) {
                Mail::to($submission->email)->send(new QuoteConfirmationMail($submission));
            }
        } catch (\Throwable $e) {
            Log::error('Quote email failed for submission #' . $submission->id . ': ' . $e->getMessage());
        }

        return redirect('/#quote')->with('quote_success', true);
    }
}
