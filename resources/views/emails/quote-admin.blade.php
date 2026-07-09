@php
    $rows = [
        'Full name'            => $submission->full_name,
        'Coverage requested'   => $submission->coverageLabel(),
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
    $dashboard = rtrim(config('app.url'), '/') . '/frank';
@endphp
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8" /><meta name="viewport" content="width=device-width, initial-scale=1.0" /><title>New quote request</title></head>
<body style="margin:0;padding:0;background:#eef2f8;font-family:Arial,Helvetica,sans-serif;color:#1f2a44;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f8;padding:24px 12px;">
  <tr><td align="center">
    <table role="presentation" width="620" cellpadding="0" cellspacing="0" style="max-width:620px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 8px 30px rgba(4,26,61,0.12);">

      <tr>
        <td style="background:linear-gradient(135deg,#072a63,#041a3d);padding:24px 30px;">
          <div style="color:#ffffff;font-size:19px;font-weight:bold;">🔔 New Quote Request</div>
          <div style="color:#9fb2d6;font-size:13px;margin-top:4px;">
            {{ $submission->created_at ? $submission->created_at->format('D, M j Y · g:i A') : now()->format('D, M j Y · g:i A') }}
            @if($submission->id) · Lead #{{ $submission->id }} @endif
          </div>
        </td>
      </tr>

      <tr>
        <td style="padding:26px 30px 8px 30px;">
          <p style="margin:0 0 4px 0;font-size:15px;color:#41506b;">
            You have a new quote request from <strong style="color:#041a3d;">{{ $submission->full_name ?: 'a website visitor' }}</strong>.
            @if($submission->email || $submission->phone)
              Reach out via
              @if($submission->phone) <a href="tel:{{ $submission->phone }}" style="color:#e31837;">{{ $submission->phone }}</a>@endif
              @if($submission->email) @if($submission->phone) or @endif <a href="mailto:{{ $submission->email }}" style="color:#e31837;">{{ $submission->email }}</a>@endif.
            @endif
          </p>
        </td>
      </tr>

      <tr>
        <td style="padding:14px 30px 6px 30px;">
          <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e4ecf7;border-radius:10px;overflow:hidden;">
            @foreach($rows as $label => $value)
              @if(!empty($value) && $value !== '—')
              <tr>
                <td style="padding:11px 16px;background:{{ $loop->even ? '#f7faff' : '#ffffff' }};font-size:12px;color:#8592ab;text-transform:uppercase;letter-spacing:.4px;width:180px;vertical-align:top;font-weight:bold;">{{ $label }}</td>
                <td style="padding:11px 16px;background:{{ $loop->even ? '#f7faff' : '#ffffff' }};font-size:14px;color:#1f2a44;white-space:pre-line;">{{ $value }}</td>
              </tr>
              @endif
            @endforeach
            <tr>
              <td style="padding:11px 16px;background:#fff;font-size:12px;color:#8592ab;text-transform:uppercase;letter-spacing:.4px;font-weight:bold;vertical-align:top;">Declaration file</td>
              <td style="padding:11px 16px;background:#fff;font-size:14px;color:#1f2a44;">
                @if($submission->declaration_name)
                  📎 {{ $submission->declaration_name }} <span style="color:#8592ab;">(attached to this email)</span>
                @else
                  <span style="color:#8592ab;">None uploaded</span>
                @endif
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <tr>
        <td style="padding:22px 30px 30px 30px;">
          <table role="presentation" cellpadding="0" cellspacing="0"><tr>
            <td style="border-radius:9px;background:#072a63;">
              <a href="{{ $dashboard }}" style="display:inline-block;padding:13px 26px;color:#ffffff;font-size:14px;font-weight:bold;text-decoration:none;border-radius:9px;">Open the lead dashboard →</a>
            </td>
          </tr></table>
          @if($submission->ip_address)
          <div style="margin-top:16px;font-size:11px;color:#9aa6bd;">Submitted from IP {{ $submission->ip_address }}</div>
          @endif
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>
