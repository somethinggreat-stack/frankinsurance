@extends('layouts.app')

@section('title', "Coverage · Auto, Home, Life &amp; Business | Frank Ibrahim Farmers Insurance")
@section('description', "Explore Auto, Home, Life, and Business insurance with Frank Ibrahim, your Farmers Insurance agent in Walled Lake, MI. Coverage tailored to Michigan families.")

@section('content')
<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow center" data-reveal>Coverage</span>
    <h1 data-reveal data-delay="1">Protection for every part of life</h1>
    <p data-reveal data-delay="2">Four essential lines of coverage, one dedicated agent. Explore what Farmers can protect — then let's tailor it to you.</p>
    <div class="crumb" data-reveal data-delay="3"><a href="/">Home</a> / <span>Coverage</span></div>
  </div>
</section>

<!-- QUICK NAV -->
<div class="trustbar">
  <div class="container trustbar-inner" style="justify-content:center">
    <div class="items" style="gap:26px">
      <a href="#auto"><b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17h14M6 17l1.5-5h9L18 17M7 12l1-4h8l1 4"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg> Auto</b></a>
      <a href="#home"><b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg> Home</b></a>
      <a href="#life"><b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 5.5-7 10-7 10z"/></svg> Life</b></a>
      <a href="#business"><b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M4 21V8h16v13M9 21v-4h6v4M8 12h.01M12 12h.01M16 12h.01"/></svg> Business</b></a>
    </div>
  </div>
</div>

<!-- AUTO -->
<section class="section" id="auto">
  <div class="container split">
    <div class="split-copy" data-reveal>
      <span class="eyebrow">01 — Auto Insurance</span>
      <h2 class="mt-1" style="font-size:clamp(2rem,3.6vw,2.9rem)">Drive Michigan roads with confidence</h2>
      <p class="lead mt-2">Michigan's no-fault system is one of the most complex in the country. I'll make sure you meet every requirement while getting real value — not just the bare minimum.</p>
      <div class="cov mt-2">
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Liability &amp; PIP</h4><p>Bodily injury, property damage, and personal injury protection structured for your budget and risk.</p></div></div>
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Collision &amp; comprehensive</h4><p>Cover damage from accidents, theft, weather, and the unexpected on Michigan roads.</p></div></div>
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Roadside &amp; rental</h4><p>Towing, rental reimbursement, and add-ons that keep you moving when things go wrong.</p></div></div>
      </div>
      <a href="/#quote" class="btn btn-dark mt-3">Quote My Auto <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    <div class="split-media" data-reveal data-delay="1">
      <img src="{{ asset('assets/cov-auto.jpg') }}" alt="Car on the road" onerror="this.style.display='none';this.parentNode.style.background='linear-gradient(140deg,var(--navy-700),var(--navy-900))';this.parentNode.style.minHeight='380px'" />
      <span class="frame"></span>
    </div>
  </div>
</section>

<!-- HOME -->
<section class="section bg-sand" id="home">
  <div class="container split reverse">
    <div class="split-media" data-reveal>
      <img src="{{ asset('assets/cov-home.jpg') }}" alt="A family home" onerror="this.style.display='none';this.parentNode.style.background='linear-gradient(140deg,var(--navy-700),var(--navy-900))';this.parentNode.style.minHeight='380px'" />
      <span class="frame"></span>
    </div>
    <div class="split-copy" data-reveal data-delay="1">
      <span class="eyebrow">02 — Home Insurance</span>
      <h2 class="mt-1" style="font-size:clamp(2rem,3.6vw,2.9rem)">Protect your biggest investment</h2>
      <p class="lead mt-2">Your home is more than four walls — it's where life happens. Let's make sure it, and everything inside it, is protected against the unexpected.</p>
      <div class="cov mt-2">
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Dwelling &amp; property</h4><p>Rebuild-cost coverage for your structure, plus protection for your belongings.</p></div></div>
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Liability &amp; medical</h4><p>Protection if someone is injured on your property, so an accident doesn't become a lawsuit.</p></div></div>
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Renters &amp; condo</h4><p>Not a homeowner yet? Affordable coverage for renters and condo owners, too.</p></div></div>
      </div>
      <a href="/#quote" class="btn btn-dark mt-3">Quote My Home <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
  </div>
</section>

<!-- LIFE -->
<section class="section" id="life">
  <div class="container split">
    <div class="split-copy" data-reveal>
      <span class="eyebrow">03 — Life Insurance</span>
      <h2 class="mt-1" style="font-size:clamp(2rem,3.6vw,2.9rem)">Security for the people you love</h2>
      <p class="lead mt-2">Life insurance is one of the most caring decisions you can make. I'll help you understand your options without the pressure — so your family is protected no matter what.</p>
      <div class="cov mt-2">
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Term life</h4><p>Affordable, straightforward coverage for a set period — ideal for young families and mortgages.</p></div></div>
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Whole &amp; universal life</h4><p>Lifelong protection that can build cash value over time.</p></div></div>
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Final expense &amp; planning</h4><p>Ease the burden on loved ones and plan ahead with dignity and confidence.</p></div></div>
      </div>
      <a href="/#quote" class="btn btn-dark mt-3">Explore Life Options <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    <div class="split-media" data-reveal data-delay="1">
      <img src="{{ asset('assets/cov-life.jpg') }}" alt="A happy family" onerror="this.style.display='none';this.parentNode.style.background='linear-gradient(140deg,var(--navy-700),var(--navy-900))';this.parentNode.style.minHeight='380px'" />
      <span class="frame"></span>
    </div>
  </div>
</section>

<!-- BUSINESS -->
<section class="section bg-sand" id="business">
  <div class="container split reverse">
    <div class="split-media" data-reveal>
      <img src="{{ asset('assets/cov-business.jpg') }}" alt="A small business" onerror="this.style.display='none';this.parentNode.style.background='linear-gradient(140deg,var(--navy-700),var(--navy-900))';this.parentNode.style.minHeight='380px'" />
      <span class="frame"></span>
    </div>
    <div class="split-copy" data-reveal data-delay="1">
      <span class="eyebrow">04 — Business Insurance</span>
      <h2 class="mt-1" style="font-size:clamp(2rem,3.6vw,2.9rem)">Keep your business moving forward</h2>
      <p class="lead mt-2">You've poured everything into your business. Let's protect it — from liability and property to the vehicles and people that keep it running.</p>
      <div class="cov mt-2">
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>General liability</h4><p>Protection against third-party claims of injury or property damage.</p></div></div>
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Commercial property &amp; auto</h4><p>Cover your space, equipment, inventory, and company vehicles.</p></div></div>
        <div class="cov-row"><span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span><div><h4>Business owner's policy (BOP)</h4><p>Bundle key coverages into one convenient, cost-effective package.</p></div></div>
      </div>
      <a href="/#quote" class="btn btn-dark mt-3">Protect My Business <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
  </div>
</section>

<!-- BUNDLE CTA -->
<section class="section">
  <div class="container">
    <div class="cta" data-reveal>
      <span class="eyebrow center" style="color:var(--gold-300)">Better Together</span>
      <h2 class="mt-2">Bundle &amp; save — the smart way to cover it all</h2>
      <p>Combining your home, auto, life, and business policies with one agent can unlock meaningful discounts and make everything easier to manage. Let's find your savings.</p>
      <div class="cta-actions">
        <a href="/#quote" class="btn btn-gold">Get My Bundle Quote</a>
        <a href="tel:+12487676887" class="btn btn-light">Call (248) 767-6887</a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
@endsection
