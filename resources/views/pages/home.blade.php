@extends('layouts.app')

@section('title', "Frank Ibrahim · Farmers Insurance | Walled Lake, MI")
@section('description', "Frank Ibrahim, your local Farmers Insurance agent in Walled Lake, Michigan. Personalized Auto, Home, Life & Business coverage backed by real, human guidance.")

@section('content')
<!-- ================= HERO ================= -->
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="hero-badge" data-reveal><span class="dot"></span> <b>Licensed Michigan Agent</b> · MI #19353044</span>
      <h1 data-reveal data-delay="1">Insurance that <em>protects</em> what matters most.</h1>
      <p class="hero-lead" data-reveal data-delay="2">Local, honest, and thorough. I'm Frank Ibrahim — your Farmers Insurance agent in Walled Lake, helping Michigan families and businesses find coverage that actually fits their lives.</p>
      <div class="hero-actions" data-reveal data-delay="3">
        <a href="#quote" class="btn btn-dark">Get My Free Quote
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a href="/services" class="btn btn-ghost">Explore Coverage</a>
      </div>
    </div>

    <div class="hero-visual hero-visual--photo" data-reveal data-delay="2">
      <span class="hero-blob"></span>
      <img class="hero-photo" src="/assets/hero.png?v=2" alt="Frank Ibrahim helping clients with their insurance coverage" />
    </div>
  </div>
</section>

<!-- ================= QUOTE (second section) ================= -->
<section class="section band" id="quote">
  <div class="container">
    <div class="section-head center" data-reveal style="margin-bottom:36px">
      <span class="eyebrow center" style="color:var(--gold-400)">Free Personalized Quote</span>
      <h2 style="color:#fff">Get Quoted Now</h2>
      <p class="lead" style="color:rgba(255,255,255,0.78);max-width:620px;margin:0 auto">Answer a few quick questions and I'll prepare insurance options tailored to you — takes about 2 minutes, no obligation.</p>
    </div>
    <div class="contact-form-card{{ session('quote_success') ? ' has-success' : '' }}" data-reveal data-delay="1" style="max-width:860px;margin:0 auto">
      <div class="form-banner">👇 PLEASE COMPLETE TO GET A QUOTE 👇</div>
      @if($errors->any())
        <div class="form-errors" role="alert">
          <strong>Please fix the following:</strong>
          <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
      @endif
      <form method="POST" action="{{ route('quote.store') }}" enctype="multipart/form-data"@if(session('quote_success')) style="display:none"@endif>
        @csrf
        @php $oldCoverage = (array) old('coverage', []); @endphp
        <div class="field">
          <label>What do you need a quote for?</label>
          <div class="qchip-row">
            <label class="qchip"><input type="checkbox" name="coverage[]" value="Home" @checked(in_array('Home', $oldCoverage)) />Home</label>
            <label class="qchip"><input type="checkbox" name="coverage[]" value="Auto" @checked(in_array('Auto', $oldCoverage)) />Auto</label>
            <label class="qchip"><input type="checkbox" name="coverage[]" value="Home & Auto Bundle" @checked(in_array('Home & Auto Bundle', $oldCoverage)) />Home &amp; Auto Bundle</label>
            <label class="qchip"><input type="checkbox" name="coverage[]" value="Renters" @checked(in_array('Renters', $oldCoverage)) />Renters</label>
            <label class="qchip"><input type="checkbox" name="coverage[]" value="Renters & Auto Bundle" @checked(in_array('Renters & Auto Bundle', $oldCoverage)) />Renters &amp; Auto Bundle</label>
            <label class="qchip"><input type="checkbox" name="coverage[]" value="Life" @checked(in_array('Life', $oldCoverage)) />Life</label>
            <label class="qchip"><input type="checkbox" name="coverage[]" value="Business" @checked(in_array('Business', $oldCoverage)) />Business</label>
          </div>
        </div>

        <div class="form-row">
          <div class="field"><label>Full Name</label><input type="text" name="full_name" value="{{ old('full_name') }}" placeholder="First and last name" /></div>
          <div class="field"><label>Date of Birth</label><input type="text" name="dob" value="{{ old('dob') }}" placeholder="MM/DD/YYYY" inputmode="numeric" maxlength="10" /></div>
        </div>
        <div class="form-row">
          <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="you@email.com" /></div>
          <div class="field"><label>Phone</label><input type="tel" name="phone" value="{{ old('phone') }}" placeholder="(248) 000-0000" /></div>
        </div>
        <p class="form-note">📞 Please complete so we can quote and contact you. Thank you!</p>

        <div class="form-row">
          <div class="field"><label>Full Address</label><input type="text" name="address" value="{{ old('address') }}" placeholder="Street, City, ZIP" /></div>
          <div class="field"><label>State</label><input type="text" name="state" value="Michigan" readonly /></div>
        </div>
        <p class="form-note">📍 We proudly serve <strong>Michigan</strong> only.</p>
        <div class="form-row">
          <div class="field"><label>Do you own your home or rent?</label><select name="home_status"><option value="">Select…</option><option @selected(old('home_status')==='Own')>Own</option><option @selected(old('home_status')==='Rent')>Rent</option><option @selected(old('home_status')==='Other')>Other</option></select></div>
          <div class="field"><label>Best time to contact you?</label><select name="best_time"><option value="">Select…</option><option @selected(old('best_time')==='Morning (9am – 12pm)')>Morning (9am – 12pm)</option><option @selected(old('best_time')==='Afternoon (12pm – 3pm)')>Afternoon (12pm – 3pm)</option><option @selected(old('best_time')==='Evening (3pm – 6pm)')>Evening (3pm – 6pm)</option><option @selected(old('best_time')==='Anytime')>Anytime</option></select></div>
        </div>
        <div class="form-row">
          <div class="field"><label>Do you currently have insurance?</label><select name="currently_insured"><option value="">Select…</option><option @selected(old('currently_insured')==='Yes')>Yes</option><option @selected(old('currently_insured')==='No')>No</option></select></div>
          <div class="field"><label>Current insurance company (if any)</label><input type="text" name="current_carrier" value="{{ old('current_carrier') }}" placeholder="e.g. State Farm, Progressive…" /></div>
        </div>

        <div class="field"><label>Other drivers — names &amp; dates of birth</label><textarea name="drivers" placeholder="e.g. John Smith — 05/12/1985&#10;Jane Smith — 09/30/1987">{{ old('drivers') }}</textarea></div>
        <div class="field"><label>Vehicles — year, make &amp; model</label><textarea name="vehicles" placeholder="e.g. 2021 Toyota RAV4&#10;2018 Honda Civic">{{ old('vehicles') }}</textarea></div>

        <div class="field">
          <label>Attach File — Insurance Declaration Pages</label>
          <input type="file" name="declarations" accept=".pdf,image/*" />
          <p class="form-note">📎 Please upload your current insurance declaration pages for Home / Auto to get a more accurate quote. PDFs or photos welcome (optional).</p>
        </div>

        <div class="field"><label>Notes</label><textarea name="notes" placeholder="Anything else we should know? (optional)">{{ old('notes') }}</textarea></div>

        <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;font-size:1.05rem;padding:17px">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
          Submit My Quote Request
        </button>
        <p class="form-note center" style="margin-top:14px">🔒 Your information is private and never sold</p>
      </form>

      <div class="form-success{{ session('quote_success') ? ' show' : '' }}">
        <div class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg></div>
        <h2>Thank you!</h2>
        <p>Your quote request is in. Frank will personally review your details and reach out shortly — usually within one business day.</p>
      </div>
    </div>
  </div>
</section>

@if(session('quote_success'))
<div class="quote-modal" id="quoteModal" role="dialog" aria-modal="true" aria-labelledby="quoteModalTitle">
  <div class="quote-modal-card" role="document">
    <button type="button" class="quote-modal-close" data-modal-close aria-label="Close">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
    </button>
    <div class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg></div>
    <h2 id="quoteModalTitle">Quote Request Submitted!</h2>
    <p>Thank you — your details are in. We've emailed you a confirmation, and Frank will personally review your request and reach out shortly, usually within one business day.</p>
    <p class="quote-modal-meta">Need to speak with someone sooner? Call <a href="tel:+12487676887">(248)&nbsp;767-6887</a>.</p>
    <button type="button" class="btn btn-gold quote-modal-ok" data-modal-close>Got it</button>
  </div>
</div>
@endif

<!-- ================= COVERAGE SECTION (tabbed) ================= -->
<section class="section" id="coverage">
  <div class="container">
    <div class="section-head center" data-reveal>
      <span class="eyebrow center">Complete Protection</span>
      <h2>Everything you need, under one roof</h2>
      <p>A Farmers<sup>®</sup> Agency you can reach — one trusted agent guiding you across all four essentials, with coverage tailored to the way Michigan families and businesses actually live.</p>
    </div>

    <div class="tabs" data-reveal>
      <div class="tabs-nav" role="tablist">
        <button class="tab-btn active" data-tab="home" role="tab">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg>
          <span>Home</span>
        </button>
        <button class="tab-btn" data-tab="auto" role="tab">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17h14M6 17l1.5-5h9L18 17M7 12l1-4h8l1 4"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
          <span>Auto</span>
        </button>
        <button class="tab-btn" data-tab="life" role="tab">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 5.5-7 10-7 10z"/></svg>
          <span>Life</span>
        </button>
        <button class="tab-btn" data-tab="business" role="tab">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M4 21V8h16v13M9 21v-4h6v4M8 12h.01M12 12h.01M16 12h.01"/></svg>
          <span>Business</span>
        </button>
      </div>

      <div class="tabs-panels">
        <!-- HOME -->
        <div class="tab-panel active" id="tab-home">
          <div class="tab-copy">
            <span class="tab-kicker">Home Insurance</span>
            <h3>Protect your biggest investment</h3>
            <p>Your home is more than four walls — it's where life happens. Let's protect it, and everything inside, from the unexpected.</p>
            <ul class="tab-list">
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Dwelling &amp; rebuild-cost coverage</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Personal belongings protection</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Liability &amp; medical payments</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Renters &amp; condo options</li>
            </ul>
            <a href="/services#home" class="tab-link">Explore Home Coverage <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </div>
          <div class="tab-visual">
            <img src="{{ asset('assets/cov-home.jpg') }}" alt="A protected family home" onerror="this.parentNode.classList.add('noimg')" />
            <span class="tab-badge"><b>100%</b><small>Peace of mind</small></span>
          </div>
        </div>

        <!-- AUTO -->
        <div class="tab-panel" id="tab-auto">
          <div class="tab-copy">
            <span class="tab-kicker">Auto Insurance</span>
            <h3>Drive Michigan roads with confidence</h3>
            <p>Michigan's no-fault system is one of the most complex in the country. I'll make sure you meet every requirement while getting real value.</p>
            <ul class="tab-list">
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> No-fault &amp; PIP, structured right</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Collision &amp; comprehensive</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Roadside assistance &amp; rental</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Multi-car &amp; safe-driver discounts</li>
            </ul>
            <a href="/services#auto" class="tab-link">Explore Auto Coverage <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </div>
          <div class="tab-visual">
            <img src="{{ asset('assets/cov-auto.jpg') }}" alt="A car on the open road" onerror="this.parentNode.classList.add('noimg')" />
            <span class="tab-badge"><b>24/7</b><small>Claims support</small></span>
          </div>
        </div>

        <!-- LIFE -->
        <div class="tab-panel" id="tab-life">
          <div class="tab-copy">
            <span class="tab-kicker">Life Insurance</span>
            <h3>Security for the people you love</h3>
            <p>Life insurance is one of the most caring decisions you can make. Understand your options without pressure, so your family is always protected.</p>
            <ul class="tab-list">
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Term life for growing families</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Whole &amp; universal life</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Final expense &amp; planning</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Explained in plain English</li>
            </ul>
            <a href="/services#life" class="tab-link">Explore Life Coverage <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </div>
          <div class="tab-visual">
            <img src="{{ asset('assets/cov-life.jpg') }}" alt="A happy, protected family" onerror="this.parentNode.classList.add('noimg')" />
            <span class="tab-badge"><b>5.0★</b><small>Client rated</small></span>
          </div>
        </div>

        <!-- BUSINESS -->
        <div class="tab-panel" id="tab-business">
          <div class="tab-copy">
            <span class="tab-kicker">Business Insurance</span>
            <h3>Keep your business moving forward</h3>
            <p>You've poured everything into your business. Let's protect it — from liability and property to the vehicles and people that keep it running.</p>
            <ul class="tab-list">
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> General liability protection</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Commercial property &amp; auto</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Business owner's policy (BOP)</li>
              <li><span class="ti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span> Coverage that scales with you</li>
            </ul>
            <a href="/services#business" class="tab-link">Explore Business Coverage <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </div>
          <div class="tab-visual">
            <img src="{{ asset('assets/cov-business.jpg') }}" alt="A thriving local business" onerror="this.parentNode.classList.add('noimg')" />
            <span class="tab-badge"><b>A+</b><small>Farmers® strength</small></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= MEET YOUR AGENT (premium) ================= -->
<section class="section agent-sec bg-sand">
  <div class="container agent-grid">
    <div class="agent-media" data-reveal>
      <span class="agent-blob"></span>
      <span class="agent-ring"></span>
      <div class="agent-photo">
        <img src="/assets/frank.jpeg" alt="Frank Ibrahim, Farmers Insurance Agent" />
        <div class="agent-namecard">
          <b>Frank Ibrahim</b>
          <span>Farmers® Agent · Walled Lake, MI</span>
        </div>
      </div>
    </div>

    <div class="agent-copy" data-reveal data-delay="1">
      <span class="eyebrow">Meet Your Agent</span>
      <h2 class="mt-1">A neighbor first,<br><em>an agent second.</em></h2>
      <p class="lead mt-2">Insurance shouldn't feel like fine print and phone trees. When you work with me, you get a real person in Walled Lake who picks up the phone, remembers your name, and treats your policy like it's my own family's.</p>

      <div class="agent-features">
        <div class="afeat">
          <span class="afeat-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
          <div><b>Independent advice, one point of contact</b><span>Bundle and manage every policy through a single trusted agent.</span></div>
        </div>
        <div class="afeat">
          <span class="afeat-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
          <div><b>Local, licensed &amp; accountable</b><span>Michigan License #19353044 — I answer to you, not a call center.</span></div>
        </div>
        <div class="afeat">
          <span class="afeat-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.2-8.56"/><path d="M12 7v5l3 2"/><path d="M17 3l4 2-2 4"/></svg></span>
          <div><b>Annual coverage reviews</b><span>Life changes — your policy should keep up. We check in every year.</span></div>
        </div>
      </div>

      <div class="agent-sign">
        <div class="agent-signature">
          <span class="sig">Frank Ibrahim</span>
          <span class="sig-role">Your Local Farmers® Agent</span>
        </div>
        <div class="agent-actions">
          <a href="/about" class="btn btn-dark">My Story <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <a href="tel:+12487676887" class="btn btn-ghost">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            Call Frank
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= CLARITY / REVIEW ================= -->
<section class="section bg-sand">
  <div class="container split">
    <div class="split-media" data-reveal>
      <img src="/assets/pic1_trans.png" alt="A family protected by comprehensive insurance coverage" style="border-radius:0;box-shadow:none;aspect-ratio:auto;object-fit:contain;background:transparent;width:100%" />
    </div>
    <div class="split-copy" data-reveal data-delay="1">
      <span class="eyebrow">A Smarter Approach</span>
      <h2 class="mt-1" style="font-size:clamp(1.6rem,2.4vw,2.1rem)">Know exactly where you stand</h2>
      <p class="mt-2" style="color:var(--slate);font-size:1rem;max-width:460px">No confusing jargon, no guesswork. I give you a clear, honest picture of your coverage — what's protected, what's exposed, and where you can save — so every decision feels simple and confident.</p>
      <ul class="feature-list">
        <li>
          <span class="fi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span>
          <div><b>Free, no-pressure policy review</b><span>I'll audit your current coverage and flag any gaps or overlaps — even if it isn't with Farmers.</span></div>
        </li>
        <li>
          <span class="fi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span>
          <div><b>Everything explained in plain English</b><span>You'll understand exactly what you're paying for — and why it matters.</span></div>
        </li>
        <li>
          <span class="fi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span>
          <div><b>Smart savings, without cutting corners</b><span>Bundle and optimize your policies to lower costs while keeping the protection you need.</span></div>
        </li>
      </ul>
      <div class="hero-actions mt-3" style="margin-bottom:0">
        <a href="#quote" class="btn btn-gold">Get My Free Review
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a href="/contact" class="btn btn-ghost">Talk to Frank</a>
      </div>
    </div>
  </div>
</section>

<!-- ================= PROCESS ================= -->
<section class="section">
  <div class="container split">
    <div class="split-copy" data-reveal>
      <span class="eyebrow">How It Works</span>
      <h2 class="mt-1" style="font-size:clamp(2rem,3.6vw,2.9rem)">Getting covered is simpler than you think</h2>
      <p class="lead mt-2">No pressure, no jargon. Just a straightforward path from "I should probably look into this" to fully protected.</p>
      <a href="#quote" class="btn btn-gold mt-3">Start Now <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    <div class="steps split-copy" data-reveal data-delay="1">
      <div class="step">
        <div class="num"></div>
        <div><h3>Tell me about you</h3><p>Share a few quick details online or over the phone — it takes about five minutes.</p></div>
      </div>
      <div class="step">
        <div class="num"></div>
        <div><h3>Get a tailored plan</h3><p>I compare options and build coverage around your real needs and budget — not a template.</p></div>
      </div>
      <div class="step">
        <div class="num"></div>
        <div><h3>Relax, you're covered</h3><p>Bind your policy, and I'll be here for reviews, changes, and claims whenever you need me.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ================= TESTIMONIALS ================= -->
<section class="section bg-sand">
  <div class="container">
    <div class="section-head center" data-reveal>
      <span class="eyebrow center">Client Stories</span>
      <h2>Trusted across Metro Detroit</h2>
    </div>
    <div class="grid g-3">
      <div class="quote-card" data-reveal>
        <div class="mark">"</div>
        <div class="stars">★★★★★</div>
        <p>Frank took the time to actually explain my Michigan auto policy instead of just selling me the cheapest thing. Ended up saving money <em>and</em> getting better coverage.</p>
        <div class="who"><span class="av">JM</span><div><b>Jessica M.</b><span>Novi, MI</span></div></div>
      </div>
      <div class="quote-card" data-reveal data-delay="1">
        <div class="mark">"</div>
        <div class="stars">★★★★★</div>
        <p>We bundled our home, two cars, and a life policy. One phone call, one agent, and honestly the easiest insurance experience we've ever had.</p>
        <div class="who"><span class="av">DR</span><div><b>David &amp; Renee</b><span>Walled Lake, MI</span></div></div>
      </div>
      <div class="quote-card" data-reveal data-delay="2">
        <div class="mark">"</div>
        <div class="stars">★★★★★</div>
        <p>When I had a claim, Frank walked me through every step and followed up personally. That's the kind of service you can't get from an 800 number.</p>
        <div class="who"><span class="av">AT</span><div><b>Anthony T.</b><span>Commerce Twp, MI</span></div></div>
      </div>
    </div>
    <div class="center" style="margin-top:40px" data-reveal>
      <a href="/reviews" class="btn btn-ghost">Read More Reviews</a>
    </div>
  </div>
</section>

<!-- ================= FOOTER ================= -->
@endsection
