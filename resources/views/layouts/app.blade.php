<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>@yield('title', 'Frank Ibrahim · Farmers Insurance | Walled Lake, MI')</title>
<meta name="description" content="@yield('description', 'Frank Ibrahim, your local Farmers Insurance agent in Walled Lake, Michigan.')" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Great+Vibes&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('css/style.css') }}?v=6" />
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="header">
  <div class="container nav">
    <a href="{{ url('/') }}" class="brand">
      <img src="{{ asset('assets/logo.png') }}" class="brand-logo" alt="Frank Ibrahim Insurance Agent" />
    </a>
    <nav class="nav-links" aria-label="Primary">
      <a href="{{ url('/') }}" @class(['active' => request()->routeIs('home')])>Home</a>
      <a href="{{ url('/about') }}" @class(['active' => request()->routeIs('about')])>About</a>
      <a href="{{ url('/services') }}" @class(['active' => request()->routeIs('services')])>Coverage</a>
      <a href="{{ url('/reviews') }}" @class(['active' => request()->routeIs('reviews')])>Reviews</a>
      <a href="{{ url('/contact') }}" @class(['active' => request()->routeIs('contact')])>Contact</a>
      <a href="{{ url('/#quote') }}" class="btn btn-gold" style="margin-top:10px;display:none;" data-mobilecta>Get a Quote</a>
    </nav>
    <div class="nav-cta">
      <a href="tel:+12487676887" class="nav-phone">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        (248) 767-6887
      </a>
      <a href="{{ url('/#quote') }}" class="btn btn-gold">Get a Quote</a>
      <button class="nav-toggle" aria-label="Menu"><span></span><span></span><span></span></button>
    </div>
  </div>
  <div class="nav-scrim"></div>
</header>

@yield('content')

<!-- ================= FOOTER ================= -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a href="{{ url('/') }}" class="footer-brand">
          <img src="{{ asset('assets/logo.png') }}" alt="Frank Ibrahim Insurance Agent" class="footer-logo" />
        </a>
        <p>Your local Farmers Insurance agent serving Walled Lake and the greater Metro Detroit area. Real protection, real people, real peace of mind.</p>
      </div>
      <div>
        <h4>Explore</h4>
        <div class="footer-links">
          <a href="{{ url('/') }}">Home</a>
          <a href="{{ url('/about') }}">About Frank</a>
          <a href="{{ url('/services') }}">Coverage</a>
          <a href="{{ url('/reviews') }}">Reviews &amp; FAQ</a>
          <a href="{{ url('/contact') }}">Contact</a>
        </div>
      </div>
      <div>
        <h4>Coverage</h4>
        <div class="footer-links">
          <a href="{{ url('/services#auto') }}">Auto Insurance</a>
          <a href="{{ url('/services#home') }}">Home Insurance</a>
          <a href="{{ url('/services#life') }}">Life Insurance</a>
          <a href="{{ url('/services#business') }}">Business Insurance</a>
          <a href="{{ url('/#quote') }}">Get a Quote</a>
        </div>
      </div>
      <div>
        <h4>Get in Touch</h4>
        <div class="footer-contact">
          <div class="fc"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg><span>305 N Pontiac Trail<br>Walled Lake, MI 48390</span></div>
          <div class="fc"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg><a href="tel:+12487676887">(248) 767-6887</a></div>
          <div class="fc"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4zM4 7l8 5 8-5"/></svg><a href="mailto:Frank.Pyasso@FarmersAgency.com">Frank.Pyasso@FarmersAgency.com</a></div>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <span id="year">{{ date('Y') }}</span> Frank Ibrahim · Farmers Insurance Agency · MI License #19353044</span>
      <div class="socials">
        <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
        <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
        <a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4 4a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM3 9h2v12H3zM9 9h2v2a3 3 0 0 1 6 0v10h-2V11a1 1 0 0 0-4 0v10H9z"/></svg></a>
      </div>
    </div>
  </div>
</footer>

<script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
