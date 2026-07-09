@extends('layouts.app')

@section('title', "Contact Frank Ibrahim | Farmers Insurance · Walled Lake, MI")
@section('description', "Contact Frank Ibrahim, Farmers Insurance agent at 305 N Pontiac Trail, Walled Lake, MI 48390. Call (248) 767-6887 or request a quote.")

@section('content')
<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow center" data-reveal>Contact</span>
    <h1 data-reveal data-delay="1">Let's start a conversation</h1>
    <p data-reveal data-delay="2">Have a question, need a review, or ready to get covered? Reach out however works best for you — I'd love to hear from you.</p>
    <div class="crumb" data-reveal data-delay="3"><a href="/">Home</a> / <span>Contact</span></div>
  </div>
</section>

<!-- CONTACT + MAP (premium) -->
<section class="section" style="padding-top:40px">
  <div class="container contact-split">

    <!-- concierge panel -->
    <aside class="contact-panel" data-reveal>
      <div class="cp-inner">
        <span class="eyebrow cp-eyebrow">Get in Touch</span>
        <h2>Let's talk about<br>your protection</h2>
        <p>Have a question, need a coverage review, or ready to get started? Reach out however works best for you — a real person will personally respond, usually within one business day.</p>

        <div class="contact-methods">
          <a href="tel:+12487676887" class="cmethod">
            <span class="cm-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
            <div><h4>Call or Text</h4><b>(248) 767-6887</b></div>
          </a>
          <a href="mailto:Frank.Pyasso@FarmersAgency.com" class="cmethod">
            <span class="cm-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4zM4 7l8 5 8-5"/></svg></span>
            <div><h4>Email</h4><b>Frank.Pyasso@FarmersAgency.com</b></div>
          </a>
          <div class="cmethod">
            <span class="cm-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
            <div><h4>Office</h4><b>305 N Pontiac Trail, Walled Lake, MI 48390</b></div>
          </div>
          <div class="cmethod">
            <span class="cm-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span>
            <div><h4>Office Hours</h4><b>Mon–Fri 9:00–6:00 · Sat by appointment</b></div>
          </div>
        </div>

        <a href="/#quote" class="btn btn-gold" style="width:100%;justify-content:center">Get My Free Quote
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>

        <div class="cp-foot">
          <span class="cp-foot-label">Follow along</span>
          <div class="cp-socials">
            <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
            <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
            <a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4 4a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM3 9h2v12H3zM9 9h2v2a3 3 0 0 1 6 0v10h-2V11a1 1 0 0 0-4 0v10H9z"/></svg></a>
          </div>
        </div>
      </div>
    </aside>

    <!-- map -->
    <div class="map-wrap" data-reveal data-delay="1">
      <iframe
        title="Frank Ibrahim Farmers Insurance office map"
        src="https://www.google.com/maps?q=305%20N%20Pontiac%20Trail%2C%20Walled%20Lake%2C%20MI%2048390&output=embed"
        style="border:0;display:block;width:100%;height:100%;min-height:520px" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      <div class="map-card" style="top:auto;bottom:22px;transform:none;left:22px;width:min(320px,calc(100% - 44px));padding:26px">
        <span class="eyebrow">Visit the Office</span>
        <h3 class="mt-1" style="font-size:1.35rem">Stop by and say hello</h3>
        <div class="map-addr">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          305 N Pontiac Trail, Walled Lake, MI 48390
        </div>
        <a href="https://www.google.com/maps/dir/?api=1&destination=305+N+Pontiac+Trail+Walled+Lake+MI+48390" target="_blank" rel="noopener" class="btn btn-dark" style="margin-top:18px;width:100%;justify-content:center">Get Directions
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </div>

  </div>
</section>

<!-- QUOTE CTA (push to homepage questionnaire) -->
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="cta" data-reveal>
      <span class="eyebrow center" style="color:var(--gold-300)">2-Minute Questionnaire</span>
      <h2 class="mt-2">Ready for a real, personalized quote?</h2>
      <p>Answer a few quick questions and Frank will prepare insurance options tailored to you — no obligation, about two minutes.</p>
      <div class="cta-actions">
        <a href="/#quote" class="btn btn-gold">Start My Free Quote</a>
        <a href="tel:+12487676887" class="btn btn-light">Call (248) 767-6887</a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
@endsection
