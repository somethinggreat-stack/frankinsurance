<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = QuoteSubmission::query()->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $submissions = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => QuoteSubmission::count(),
            'today' => QuoteSubmission::where('created_at', '>=', Carbon::today())->count(),
            'week'  => QuoteSubmission::where('created_at', '>=', Carbon::now()->subDays(7))->count(),
            'files' => QuoteSubmission::whereNotNull('declaration_path')->count(),
        ];

        return view('dashboard.index', compact('submissions', 'stats', 'search'));
    }

    public function show(QuoteSubmission $submission)
    {
        return view('dashboard.show', compact('submission'));
    }

    public function download(QuoteSubmission $submission)
    {
        abort_unless(
            $submission->declaration_path && Storage::disk('local')->exists($submission->declaration_path),
            404
        );

        return Storage::disk('local')->download(
            $submission->declaration_path,
            $submission->declaration_name ?: 'declaration-pages'
        );
    }
}
