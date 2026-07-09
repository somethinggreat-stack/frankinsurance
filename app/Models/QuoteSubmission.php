<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteSubmission extends Model
{
    protected $table = 'quote_submissions';

    protected $fillable = [
        'coverage',
        'full_name',
        'dob',
        'email',
        'phone',
        'address',
        'state',
        'home_status',
        'best_time',
        'currently_insured',
        'current_carrier',
        'drivers',
        'vehicles',
        'notes',
        'declaration_path',
        'declaration_name',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'coverage'   => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Human-friendly summary of the coverage types requested.
     */
    public function coverageLabel(): string
    {
        $c = $this->coverage;

        if (is_array($c) && count($c)) {
            return implode(', ', $c);
        }

        return '—';
    }

    public function displayName(): string
    {
        return $this->full_name ?: 'Website visitor';
    }
}
