@extends('layouts.app')

@section('title', "About Frank Ibrahim | Farmers Insurance Agent · Walled Lake, MI")
@section('description', "Meet Frank Ibrahim — a licensed Farmers Insurance agent in Walled Lake, Michigan, dedicated to honest guidance and coverage that fits your life.")

@section('content')
<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow center" data-reveal>About</span>
    <h1 data-reveal data-delay="1">Insurance, the way it should feel</h1>
    <p data-reveal data-delay="2">Personal. Honest. Local. Get to know the agent behind the policy — and why so many Michigan families trust Frank with what matters most.</p>
    <div class="crumb" data-reveal data-delay="3"><a href="/">Home</a> / <span>About</span></div>
  </div>
</section>

<!-- STORY SPLIT -->
<section class="section">
  <div class="container split">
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
    <div class="split-copy" data-reveal data-delay="1">
      <span class="eyebrow">My Story</span>
      <h2 class="mt-1" style="font-size:clamp(2rem,3.6vw,2.9rem)">Hi, I'm Frank Ibrahim.</h2>
      <p class="lead mt-2">I built my agency on a simple idea: insurance should be handled by someone who knows you, not a stranger reading from a script.</p>
      <p class="mt-2" style="color:var(--slate)">As a Farmers Insurance agent based right here in Walled Lake, I help families and business owners across Metro Detroit protect their homes, cars, loved ones, and livelihoods. I take the time to understand your situation, explain your options in plain English, and make sure the coverage you're paying for is coverage you'd actually want in a crisis.</p>
      <p class="mt-2" style="color:var(--slate)">Whether you're insuring your first car, buying a home, growing a business, or thinking about your family's future, I'm the person you can call — and the one who'll pick up.</p>
      <div class="pills">
        <li>Michigan License #19353044</li>
        <li>Farmers® Authorized Agent</li>
        <li>Walled Lake, MI</li>
        <li>Home · Auto · Life · Business</li>
      </div>
    </div>
  </div>
</section>

<!-- VALUES -->
<section class="section bg-sand">
  <div class="container">
    <div class="section-head center" data-reveal>
      <span class="eyebrow center">What I Stand For</span>
      <h2>Values that shape every policy</h2>
      <p>These aren't slogans — they're the standard I hold myself to with every client, every quote, and every claim.</p>
    </div>
    <div class="grid g-3">
      <div class="value" data-reveal>
        <span class="vi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
        <h3>Honesty first</h3>
        <p>I'll tell you what you need — and just as importantly, what you don't. No upselling, no fine-print surprises.</p>
      </div>
      <div class="value" data-reveal data-delay="1">
        <span class="vi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
        <h3>People over policies</h3>
        <p>You're a neighbor, not a number. I remember your family, your goals, and the details that matter.</p>
      </div>
      <div class="value" data-reveal data-delay="2">
        <span class="vi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span>
        <h3>Always reachable</h3>
        <p>Questions don't keep business hours. When you need me — for a claim, a change, or advice — I'm here.</p>
      </div>
      <div class="value" data-reveal>
        <span class="vi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span>
        <h3>Thoroughness</h3>
        <p>I review the whole picture so gaps don't hide between policies. Coverage that connects, not coverage that collides.</p>
      </div>
      <div class="value" data-reveal data-delay="1">
        <span class="vi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg></span>
        <h3>Rooted locally</h3>
        <p>I live and work in this community. Supporting Metro Detroit families isn't a market to me — it's home.</p>
      </div>
      <div class="value" data-reveal data-delay="2">
        <span class="vi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg></span>
        <h3>Long-term thinking</h3>
        <p>Your needs evolve. I plan for where you're headed, not just where you are today.</p>
      </div>
    </div>
  </div>
</section>

<!-- CREDENTIALS BAND -->
<section class="section band">
  <div class="container split">
    <div class="split-copy" data-reveal>
      <span class="eyebrow" style="color:var(--gold-300)">Credentials &amp; Trust</span>
      <h2 class="mt-1" style="font-size:clamp(2rem,3.6vw,2.9rem);color:#fff">Backed by Farmers,<br>powered by people</h2>
      <p class="lead mt-2">You get the strength and stability of one of America's most recognized insurance brands — delivered with the care of a local, independent agent who knows your name.</p>
      <a href="/contact" class="btn btn-gold mt-3">Come Say Hello <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    <div class="split-copy grid g-2" data-reveal data-delay="1" style="gap:20px">
      <div class="stat" style="background:rgba(255,255,255,0.05);border-radius:16px;padding:30px 20px"><b><span data-count="15" data-suffix="+">0</span></b><span>Years of experience</span></div>
      <div class="stat" style="background:rgba(255,255,255,0.05);border-radius:16px;padding:30px 20px"><b><span data-count="500" data-suffix="+">0</span></b><span>Families &amp; businesses served</span></div>
      <div class="stat" style="background:rgba(255,255,255,0.05);border-radius:16px;padding:30px 20px"><b>A+</b><span>Farmers® financial strength</span></div>
      <div class="stat" style="background:rgba(255,255,255,0.05);border-radius:16px;padding:30px 20px"><b>5.0★</b><span>Average client rating</span></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta" data-reveal>
      <span class="eyebrow center" style="color:var(--gold-300)">Let's Talk</span>
      <h2 class="mt-2">Your coverage deserves a conversation</h2>
      <p>Reach out and let's find out what real, personal protection looks like for you and your family.</p>
      <div class="cta-actions">
        <a href="/#quote" class="btn btn-gold">Get My Free Quote</a>
        <a href="/contact" class="btn btn-light">Contact Frank</a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
@endsection
