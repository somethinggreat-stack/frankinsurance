@extends('dashboard.layout')

@section('title', 'Lead #' . $submission->id)

@section('body')
  <a class="back" href="{{ route('admin.dashboard') }}">← All leads</a>

  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap">
      <div>
        <h1 style="margin-bottom:2px">{{ $submission->displayName() }}</h1>
        <div class="muted">Lead #{{ $submission->id }} · received {{ optional($submission->created_at)->format('l, M j, Y \a\t g:i A') }}</div>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        @if($submission->phone)<a class="btn-red" href="tel:{{ $submission->phone }}">📞 Call</a>@endif
        @if($submission->email)<a class="btn-red" style="background:#072a63" href="mailto:{{ $submission->email }}">✉️ Email</a>@endif
      </div>
    </div>

    <div style="margin:18px 0 4px">
      @forelse(($submission->coverage ?? []) as $c)<span class="pill">{{ $c }}</span>@empty<span class="muted">No coverage selected</span>@endforelse
    </div>
  </div>

  <div class="card">
    <dl class="kv">
      @php
        $fields = [
          'Email'                => $submission->email,
          'Phone'                => $submission->phone,
          'Date of birth'        => $submission->dob,
          'Address'              => $submission->address,
          'State'                => $submission->state,
          'Owns or rents'        => $submission->home_status,
          'Best time to contact' => $submission->best_time,
          'Currently insured'    => $submission->currently_insured,
          'Current carrier'      => $submission->current_carrier,
          'Other drivers'        => $submission->drivers,
          'Vehicles'             => $submission->vehicles,
          'Notes'                => $submission->notes,
        ];
      @endphp
      @foreach($fields as $label => $value)
        <dt>{{ $label }}</dt>
        <dd>{{ $value ?: '—' }}</dd>
      @endforeach

      <dt>Declaration pages</dt>
      <dd>
        @if($submission->declaration_path)
          <a class="btn-red" style="padding:9px 16px" href="{{ route('admin.submission.file', $submission) }}">⬇ Download {{ $submission->declaration_name ?: 'file' }}</a>
        @else
          <span class="muted">None uploaded</span>
        @endif
      </dd>
    </dl>

    <div class="muted" style="margin-top:18px;font-size:12px">
      Submitted from IP {{ $submission->ip_address ?: 'unknown' }}
    </div>
  </div>
@endsection
