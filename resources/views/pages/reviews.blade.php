@extends('layouts.app')

@section('title', "Reviews &amp; FAQ | Frank Ibrahim · Farmers Insurance")
@section('description', "See what Michigan clients say about Frank Ibrahim, Farmers Insurance agent in Walled Lake, plus answers to common insurance questions.")

@section('content')
<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow center" data-reveal>Reviews &amp; FAQ</span>
    <h1 data-reveal data-delay="1">What clients say</h1>
    <p data-reveal data-delay="2">Don't just take my word for it. Here's what Michigan families and business owners think about working with me — plus answers to the questions I hear most.</p>
    <div class="crumb" data-reveal data-delay="3"><a href="/">Home</a> / <span>Reviews &amp; FAQ</span></div>
  </div>
</section>

<!-- RATING STRIP -->
<div class="trustbar">
  <div class="container trustbar-inner" style="justify-content:center;gap:44px">
    <div class="center"><b class="serif" style="font-size:2.2rem;color:var(--navy-800);line-height:1">5.0</b><div class="stars">★★★★★</div></div>
    <div style="height:40px;width:1px;background:var(--line)"></div>
    <div><b class="serif" style="font-size:1.4rem;color:var(--navy-800)">Rated excellent</b><p style="font-size:.86rem;color:var(--muted);margin:0">By clients across Metro Detroit</p></div>
  </div>
</div>

<!-- REVIEWS GRID -->
<section class="section">
  <div class="container">
    <div class="grid g-3">
      <div class="quote-card" data-reveal>
        <div class="mark">"</div><div class="stars">★★★★★</div>
        <p>Frank took the time to actually explain my Michigan auto policy instead of just selling me the cheapest option. I ended up saving money and getting better coverage.</p>
        <div class="who"><span class="av">JM</span><div><b>Jessica M.</b><span>Novi, MI</span></div></div>
      </div>
      <div class="quote-card" data-reveal data-delay="1">
        <div class="mark">"</div><div class="stars">★★★★★</div>
        <p>We bundled our home, two cars, and a life policy. One phone call, one agent — honestly the easiest insurance experience we've ever had.</p>
        <div class="who"><span class="av">DR</span><div><b>David &amp; Renee</b><span>Walled Lake, MI</span></div></div>
      </div>
      <div class="quote-card" data-reveal data-delay="2">
        <div class="mark">"</div><div class="stars">★★★★★</div>
        <p>When I had a claim, Frank walked me through every step and followed up personally. That's service you can't get from an 800 number.</p>
        <div class="who"><span class="av">AT</span><div><b>Anthony T.</b><span>Commerce Twp, MI</span></div></div>
      </div>
      <div class="quote-card" data-reveal>
        <div class="mark">"</div><div class="stars">★★★★★</div>
        <p>As a small business owner, I needed coverage that made sense without breaking the bank. Frank built exactly the right policy and explained every piece.</p>
        <div class="who"><span class="av">MK</span><div><b>Maria K.</b><span>Wixom, MI</span></div></div>
      </div>
      <div class="quote-card" data-reveal data-delay="1">
        <div class="mark">"</div><div class="stars">★★★★★</div>
        <p>Getting a quote was effortless and Frank actually saved us money. He's responsive, honest, and genuinely wants what's best for you.</p>
        <div class="who"><span class="av">SK</span><div><b>Sarah K.</b><span>Walled Lake, MI</span></div></div>
      </div>
      <div class="quote-card" data-reveal data-delay="2">
        <div class="mark">"</div><div class="stars">★★★★★</div>
        <p>I've referred three family members to Frank. Every one of them thanked me. That says everything you need to know.</p>
        <div class="who"><span class="av">RB</span><div><b>Robert B.</b><span>White Lake, MI</span></div></div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section bg-sand">
  <div class="container" style="max-width:860px">
    <div class="section-head center" data-reveal>
      <span class="eyebrow center">Good to Know</span>
      <h2>Frequently asked questions</h2>
      <p>Straight answers to the questions I hear most. Don't see yours? Just reach out.</p>
    </div>

    <div data-reveal>
      <div class="acc">
        <button class="acc-q">Do you only offer Farmers Insurance? <span class="pm"></span></button>
        <div class="acc-a"><p>Yes — as an authorized Farmers® agent, I represent Farmers Insurance and its family of products. That focus means I know these policies inside and out and can match you with the right coverage across auto, home, life, and business, all under one roof.</p></div>
      </div>
      <div class="acc">
        <button class="acc-q">How much can I save by bundling? <span class="pm"></span></button>
        <div class="acc-a"><p>Bundling multiple policies — like home and auto — often unlocks meaningful multi-policy discounts, and many clients save several hundred dollars a year or more. The exact amount depends on your situation, which is why I'll build a personalized quote to show your real numbers.</p></div>
      </div>
      <div class="acc">
        <button class="acc-q">How does Michigan no-fault auto insurance work? <span class="pm"></span></button>
        <div class="acc-a"><p>Michigan's no-fault system is unique and has several coverage levels for personal injury protection (PIP). It can be confusing, but that's exactly where I come in — I'll walk you through your required and optional coverages so you understand what you're paying for and are protected the way you want to be.</p></div>
      </div>
      <div class="acc">
        <button class="acc-q">What do I need to get a quote? <span class="pm"></span></button>
        <div class="acc-a"><p>Not much to start — just some basic details about what you'd like to insure and how to reach you. For auto, having your vehicle info and driver's license handy helps; for home, your address and a few property details. You can begin online in about five minutes, and I'll follow up for anything else.</p></div>
      </div>
      <div class="acc">
        <button class="acc-q">Will you review my current policy from another company? <span class="pm"></span></button>
        <div class="acc-a"><p>Absolutely, and there's no cost or obligation. Bring me your current policy and I'll give it an honest review — highlighting any gaps, overlaps, or opportunities to improve your coverage or lower your rate. Even if staying put is best for you, I'll tell you that.</p></div>
      </div>
      <div class="acc">
        <button class="acc-q">What happens if I need to file a claim? <span class="pm"></span></button>
        <div class="acc-a"><p>You call me. I'll walk you through the process, help you gather what you need, and follow up personally to make sure things move along. Farmers also offers 24/7 claims support, so help is always available — but you'll never feel like you're navigating it alone.</p></div>
      </div>
      <div class="acc">
        <button class="acc-q">Which areas do you serve? <span class="pm"></span></button>
        <div class="acc-a"><p>I'm based in Walled Lake and proudly serve families and businesses throughout Metro Detroit and across Michigan — including Novi, Commerce Township, Wixom, White Lake, West Bloomfield, and the surrounding communities.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta" data-reveal>
      <span class="eyebrow center" style="color:var(--gold-300)">Join Them</span>
      <h2 class="mt-2">Become my next five-star client</h2>
      <p>See for yourself why Michigan families trust Frank with their most important protection. Get started with a free quote today.</p>
      <div class="cta-actions">
        <a href="/#quote" class="btn btn-gold">Get My Free Quote</a>
        <a href="/contact" class="btn btn-light">Ask a Question</a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
@endsection
