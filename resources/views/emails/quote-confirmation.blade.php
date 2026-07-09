@php
    $phone  = config('frank.phone');
    $phoneL = config('frank.phone_link');
    $addr   = config('frank.address');
    $email  = config('frank.public_email');
    $license= config('frank.license');
    $name   = $submission->full_name ?: 'there';
    $frankPhoto = public_path('assets/frank.jpeg');
    $serviceCard = public_path('assets/service-card.jpg');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Your quote request is in</title>
</head>
<body style="margin:0;padding:0;background:#eef2f8;font-family:Arial,Helvetica,sans-serif;color:#1f2a44;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f8;padding:24px 12px;">
  <tr><td align="center">
    <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 8px 30px rgba(4,26,61,0.12);">

      <!-- Header -->
      <tr>
        <td style="background:linear-gradient(135deg,#072a63,#041a3d);padding:30px 36px;">
          <table role="presentation" width="100%"><tr>
            <td style="color:#ffffff;font-size:20px;font-weight:bold;letter-spacing:.3px;">
              Frank Ibrahim <span style="color:#e31837;">·</span> Farmers Insurance
            </td>
          </tr></table>
        </td>
      </tr>

      <!-- Hero / thank you -->
      <tr>
        <td style="padding:38px 36px 8px 36px;">
          <div style="display:inline-block;background:#e8f5ee;color:#1a7f46;font-size:12px;font-weight:bold;padding:7px 14px;border-radius:999px;letter-spacing:.4px;">✅ REQUEST RECEIVED</div>
          <h1 style="margin:18px 0 10px 0;font-size:26px;line-height:1.25;color:#041a3d;">Thank you, {{ $name }} — you're one step closer to real protection.</h1>
          <p style="margin:0 0 16px 0;font-size:15px;line-height:1.7;color:#41506b;">
            Your quote request has landed safely in my inbox. I personally review every request myself —
            no call centers, no bots. I'll look over your details and reach out with tailored options,
            usually <strong>within one business day</strong>.
          </p>
        </td>
      </tr>

      @if(is_array($submission->coverage) && count($submission->coverage))
      <!-- Recap -->
      <tr>
        <td style="padding:6px 36px 8px 36px;">
          <table role="presentation" width="100%" style="background:#f5f8fd;border:1px solid #e4ecf7;border-radius:12px;">
            <tr><td style="padding:16px 20px;">
              <div style="font-size:12px;font-weight:bold;color:#8592ab;letter-spacing:.5px;text-transform:uppercase;">You asked us to quote</div>
              <div style="font-size:16px;font-weight:bold;color:#072a63;margin-top:6px;">{{ implode('  ·  ', $submission->coverage) }}</div>
            </td></tr>
          </table>
        </td>
      </tr>
      @endif

      <!-- Primary CTA -->
      <tr>
        <td style="padding:22px 36px 6px 36px;">
          <p style="margin:0 0 16px 0;font-size:15px;line-height:1.7;color:#41506b;">
            Can't wait? The fastest way to lock in your rate is a quick call — I'm happy to answer
            questions and get you covered today.
          </p>
          <table role="presentation" cellpadding="0" cellspacing="0">
            <tr>
              <td style="border-radius:10px;background:#e31837;">
                <a href="tel:{{ $phoneL }}" style="display:inline-block;padding:15px 30px;color:#ffffff;font-size:16px;font-weight:bold;text-decoration:none;border-radius:10px;">📞 Call Frank — {{ $phone }}</a>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <!-- Digital business card -->
      <tr>
        <td style="padding:28px 36px 8px 36px;">
          <div style="font-size:12px;font-weight:bold;color:#8592ab;letter-spacing:.5px;text-transform:uppercase;margin-bottom:10px;">Your agent's card — save it</div>
          <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:linear-gradient(135deg,#072a63,#041a3d);border-radius:14px;">
            <tr>
              <td style="padding:24px;">
                <table role="presentation" width="100%"><tr>
                  @if(file_exists($frankPhoto))
                  <td width="84" valign="top" style="width:84px;">
                    <img src="{{ $message->embed($frankPhoto) }}" width="72" height="72" alt="Frank Ibrahim" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.35);display:block;" />
                  </td>
                  @endif
                  <td valign="top" style="color:#ffffff;">
                    <div style="font-size:18px;font-weight:bold;">Frank Ibrahim</div>
                    <div style="font-size:12px;color:#c9d6ee;margin:2px 0 12px 0;">Farmers® Insurance Agent · Walled Lake, MI</div>
                    <div style="font-size:13px;color:#eaf1ff;line-height:1.9;">
                      📞 <a href="tel:{{ $phoneL }}" style="color:#ffffff;text-decoration:none;">{{ $phone }}</a><br>
                      ✉️ <a href="mailto:{{ $email }}" style="color:#ffffff;text-decoration:none;">{{ $email }}</a><br>
                      📍 {{ $addr }}
                    </div>
                  </td>
                </tr></table>
                <div style="margin-top:16px;padding-top:14px;border-top:1px solid rgba(255,255,255,.15);text-align:center;color:#ffd9df;font-size:13px;font-weight:bold;letter-spacing:1px;">
                  HOME &nbsp;|&nbsp; AUTO &nbsp;|&nbsp; LIFE &nbsp;|&nbsp; BUSINESS
                </div>
                <div style="margin-top:8px;text-align:center;color:#9fb2d6;font-size:11px;">{{ $license }}</div>
              </td>
            </tr>
          </table>

          @if(file_exists($serviceCard))
          <div style="margin-top:14px;">
            <img src="{{ $message->embed($serviceCard) }}" alt="Frank Ibrahim — Farmers Insurance" style="width:100%;max-width:528px;border-radius:12px;display:block;border:1px solid #e4ecf7;" />
          </div>
          @endif
        </td>
      </tr>

      <!-- Reassurance -->
      <tr>
        <td style="padding:22px 36px 34px 36px;">
          <p style="margin:0;font-size:13px;line-height:1.7;color:#7b88a1;">
            🔒 Your information is private and never sold. You're receiving this because you requested a
            quote at insurancebyfrank.com. If this wasn't you, simply ignore this email.
          </p>
        </td>
      </tr>

      <!-- Footer -->
      <tr>
        <td style="background:#041a3d;padding:22px 36px;text-align:center;">
          <div style="color:#ffffff;font-size:14px;font-weight:bold;">Frank Ibrahim · Farmers Insurance</div>
          <div style="color:#8ea3c9;font-size:12px;margin-top:5px;">{{ $addr }} · {{ $license }}</div>
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>
