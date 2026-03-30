<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sport Clothes — Official Club Sportswear</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="sp-nav navbar navbar-expand-md">
  <div class="container">
    <a class="sp-brand" href="{{ route('home') }}">SPORT <span>CLOTHES</span></a>
    <button class="navbar-toggler border-0 ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#spNav">
      <span style="color:#fff;font-size:1.5rem;">&#9776;</span>
    </button>
    <div class="collapse navbar-collapse" id="spNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#clubs">Clubs</a></li>
        <li class="nav-item"><a class="nav-link" href="#products">Collections</a></li>
        <li class="nav-item"><a class="nav-link btn-cart ms-2" href="{{ route('cart.index') }}">&#128722; Cart</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="clubs-ticker">
  <div class="clubs-ticker-inner">
    @php $clubs=['REAL MADRID','FC BARCELONA','MANCHESTER UNITED','LIVERPOOL FC','JUVENTUS','PSG','MANCHESTER CITY','CHELSEA FC','ARSENAL FC','BAYERN MUNICH','AC MILAN','BORUSSIA DORTMUND','AL NASSR','AL AHLY']; @endphp
    @foreach(array_merge($clubs,$clubs) as $c)
    <span class="ticker-item"><svg viewBox="0 0 20 20" fill="currentColor" width="14" height="14"><polygon points="10,1 12.9,7 19.5,7.6 14.5,12 16.2,18.5 10,15 3.8,18.5 5.5,12 0.5,7.6 7.1,7"/></svg>{{ $c }}</span>
    @endforeach
  </div>
</div>

<header class="sp-hero">
  <p class="sp-hero-eyebrow">&#9733; Official Licensed Club Sportswear &#9733;</p>
  <h1>SPORT <span>CLOTHES</span></h1>
  <div class="sp-hero-line"></div>
  <p class="sp-hero-sub">Premium Performance Gear for True Champions</p>
  <p style="color:#555;font-size:0.82rem;letter-spacing:2px;margin-top:0.5rem;position:relative;text-transform:uppercase;">Authentic Kits &bull; Training Wear &bull; Fan Jerseys &bull; Accessories</p>
  <div class="mt-4 d-flex gap-3 justify-content-center flex-wrap" style="position:relative;">
    <a href="#products" class="btn-sp-primary" style="padding:0.85rem 2.5rem;font-size:1rem;">Shop Now</a>
    <a href="#clubs" class="btn-sp-outline" style="padding:0.85rem 2.5rem;font-size:1rem;">Browse Clubs</a>
  </div>
</header>

<section class="clubs-section" id="clubs">
  <div class="container">
    <p class="section-label">&#9733; Official Partners &#9733;</p>
    <h2 class="section-title">Top Clubs</h2>
    <div class="section-line"></div>
    <div class="row g-3 justify-content-center">
      <div class="col-6 col-sm-4 col-md-3 col-lg-2"><div class="club-card" style="--club-color:#FEBE10;"><div class="club-logo"><svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><path d="M100 8 L172 36 L172 112 Q172 165 100 192 Q28 165 28 112 L28 36 Z" fill="#00529F" stroke="#FEBE10" stroke-width="5"/><path d="M100 22 L158 46 L158 110 Q158 156 100 178 Q42 156 42 110 L42 46 Z" fill="none" stroke="#fff" stroke-width="2.5"/><path d="M74 40 L82 26 L90 40 L100 22 L110 40 L118 26 L126 40 L121 47 L79 47 Z" fill="#FEBE10"/><text x="100" y="108" text-anchor="middle" fill="#FEBE10" font-size="30" font-weight="900" font-family="Georgia,serif" letter-spacing="3">RM</text><text x="100" y="148" text-anchor="middle" fill="#fff" font-size="11" font-weight="700" font-family="Arial,sans-serif" letter-spacing="3">REAL MADRID</text><text x="100" y="163" text-anchor="middle" fill="#FEBE10" font-size="9" font-family="Arial,sans-serif" letter-spacing="2">C.F.</text></svg></div><div class="club-name">Real Madrid</div></div></div>
      <div class="col-6 col-sm-4 col-md-3 col-lg-2"><div class="club-card" style="--club-color:#A50044;"><div class="club-logo"><svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><path d="M100 8 L172 36 L172 112 Q172 165 100 192 Q28 165 28 112 L28 36 Z" fill="#004D98" stroke="#A50044" stroke-width="4"/><clipPath id="barca"><path d="M100 8 L172 36 L172 112 Q172 165 100 192 Q28 165 28 112 L28 36 Z"/></clipPath><rect x="28" y="8" width="36" height="184" fill="#FFCC00" clip-path="url(#barca)"/><rect x="28" y="8" width="72" height="36" fill="#FFCC00" clip-path="url(#barca)"/><rect x="40" y="8" width="12" height="184" fill="#DB0030" clip-path="url(#barca)"/><rect x="28" y="26" width="72" height="12" fill="#DB0030" clip-path="url(#barca)"/><rect x="100" y="8" width="14" height="184" fill="#DB0030" clip-path="url(#barca)"/><rect x="114" y="8" width="14" height="184" fill="#004D98" clip-path="url(#barca)"/><rect x="128" y="8" width="14" height="184" fill="#DB0030" clip-path="url(#barca)"/><rect x="142" y="8" width="14" height="184" fill="#004D98" clip-path="url(#barca)"/><rect x="156" y="8" width="16" height="184" fill="#DB0030" clip-path="url(#barca)"/><circle cx="100" cy="118" r="32" fill="#004D98" stroke="#FFCC00" stroke-width="3"/><text x="100" y="113" text-anchor="middle" fill="#FFCC00" font-size="15" font-weight="900" font-family="Georgia,serif">FCB</text><text x="100" y="129" text-anchor="middle" fill="#fff" font-size="8" font-family="Arial,sans-serif">BARCELONA</text></svg></div><div class="club-name">Barcelona</div></div></div>
      <div class="col-6 col-sm-4 col-md-3 col-lg-2"><div class="club-card" style="--club-color:#C8102E;"><div class="club-logo"><svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><path d="M100 8 L172 36 L172 116 Q172 164 100 190 Q28 164 28 116 L28 36 Z" fill="#C8102E" stroke="#00B2A9" stroke-width="5"/><ellipse cx="100" cy="82" rx="24" ry="30" fill="#FFD700"/><ellipse cx="100" cy="58" rx="15" ry="13" fill="#FFD700"/><path d="M116 56 L130 50 L120 62 Z" fill="#FFD700"/><circle cx="108" cy="55" r="3.5" fill="#C8102E"/><path d="M76 80 Q52 66 46 82 Q58 93 76 90 Z" fill="#FFD700"/><path d="M124 80 Q148 66 154 82 Q142 93 124 90 Z" fill="#FFD700"/><line x1="92" y1="112" x2="87" y2="132" stroke="#FFD700" stroke-width="5"/><line x1="108" y1="112" x2="113" y2="132" stroke="#FFD700" stroke-width="5"/><rect x="38" y="140" width="124" height="24" rx="4" fill="#FFD700"/><text x="100" y="156" text-anchor="middle" fill="#C8102E" font-size="7.5" font-weight="900" font-family="Arial,sans-serif">YOU'LL NEVER WALK ALONE</text><text x="100" y="178" text-anchor="middle" fill="#FFD700" font-size="11" font-weight="700" font-family="Arial,sans-serif" letter-spacing="3">LFC</text></svg></div><div class="club-name">Liverpool</div></div></div>
      <div class="col-6 col-sm-4 col-md-3 col-lg-2"><div class="club-card" style="--club-color:#6CABDD;"><div class="club-logo"><svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><circle cx="100" cy="100" r="92" fill="#6CABDD" stroke="#fff" stroke-width="5"/><circle cx="100" cy="100" r="76" fill="#fff"/><circle cx="100" cy="100" r="60" fill="#6CABDD"/><path d="M62 108 Q100 86 138 108 L133 120 Q100 104 67 120 Z" fill="#fff"/><path d="M84 108 L84 90 L100 82 L116 90 L116 108" fill="none" stroke="#fff" stroke-width="4"/><rect x="96" y="82" width="8" height="26" fill="#fff"/><path d="M84 90 L116 90" stroke="#fff" stroke-width="4"/><path d="M100 55 L114 72 L110 72 L110 88 L90 88 L90 72 L86 72 Z" fill="#FFD700"/><text x="100" y="152" text-anchor="middle" fill="#fff" font-size="10" font-weight="700" font-family="Arial,sans-serif" letter-spacing="2">MAN CITY</text></svg></div><div class="club-name">Man City</div></div></div>
      <div class="col-6 col-sm-4 col-md-3 col-lg-2"><div class="club-card" style="--club-color:#EF0107;"><div class="club-logo"><svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><path d="M100 8 L172 36 L172 118 Q172 166 100 192 Q28 166 28 118 L28 36 Z" fill="#EF0107" stroke="#fff" stroke-width="4"/><rect x="42" y="90" width="116" height="26" rx="10" fill="#fff"/><rect x="148" y="94" width="32" height="18" rx="7" fill="#fff"/><circle cx="70" cy="124" r="14" fill="#fff" stroke="#EF0107" stroke-width="2.5"/><circle cx="70" cy="124" r="6" fill="#EF0107"/><circle cx="108" cy="124" r="14" fill="#fff" stroke="#EF0107" stroke-width="2.5"/><circle cx="108" cy="124" r="6" fill="#EF0107"/><rect x="44" y="82" width="18" height="10" rx="4" fill="#fff"/><text x="100" y="62" text-anchor="middle" fill="#fff" font-size="12" font-weight="900" font-family="Arial,sans-serif" letter-spacing="3">ARSENAL</text><text x="100" y="76" text-anchor="middle" fill="#FFD700" font-size="8.5" font-family="Arial,sans-serif" letter-spacing="2">LONDON</text><text x="100" y="178" text-anchor="middle" fill="#FFD700" font-size="9" font-weight="700" font-family="Arial,sans-serif" letter-spacing="2">AFC · 1886</text></svg></div><div class="club-name">Arsenal</div></div></div>
      <div class="col-6 col-sm-4 col-md-3 col-lg-2"><div class="club-card" style="--club-color:#FB090B;"><div class="club-logo"><svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><path d="M100 8 L172 36 L172 118 Q172 166 100 192 Q28 166 28 118 L28 36 Z" fill="#FB090B" stroke="#000" stroke-width="4"/><clipPath id="milan"><path d="M100 8 L172 36 L172 118 Q172 166 100 192 Q28 166 28 118 L28 36 Z"/></clipPath><rect x="28" y="8" width="24" height="184" fill="#FB090B" clip-path="url(#milan)"/><rect x="52" y="8" width="24" height="184" fill="#000" clip-path="url(#milan)"/><rect x="76" y="8" width="24" height="184" fill="#FB090B" clip-path="url(#milan)"/><rect x="100" y="8" width="24" height="184" fill="#000" clip-path="url(#milan)"/><rect x="124" y="8" width="24" height="184" fill="#FB090B" clip-path="url(#milan)"/><rect x="148" y="8" width="24" height="184" fill="#000" clip-path="url(#milan)"/><ellipse cx="100" cy="108" rx="40" ry="44" fill="#000" stroke="#FFD700" stroke-width="3.5"/><text x="100" y="100" text-anchor="middle" fill="#FB090B" font-size="20" font-weight="900" font-family="Georgia,serif">ACM</text><text x="100" y="118" text-anchor="middle" fill="#FFD700" font-size="9" font-family="Arial,sans-serif" letter-spacing="2">MILAN 1899</text></svg></div><div class="club-name">AC Milan</div></div></div>
      <div class="col-6 col-sm-4 col-md-3 col-lg-2"><div class="club-card" style="--club-color:#FFD700;"><div class="club-logo"><svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><circle cx="100" cy="100" r="92" fill="#1A4B8C" stroke="#FFD700" stroke-width="5"/><circle cx="100" cy="100" r="76" fill="none" stroke="#FFD700" stroke-width="2"/><text x="100" y="72" text-anchor="middle" fill="#FFD700" font-size="13" font-weight="900" font-family="Arial Black,sans-serif" letter-spacing="2">النصر</text><text x="100" y="92" text-anchor="middle" fill="#fff" font-size="9" font-family="Arial,sans-serif">AL NASSR FC</text><path d="M70 105 L100 88 L130 105 L125 130 L100 140 L75 130 Z" fill="#FFD700"/><text x="100" y="122" text-anchor="middle" fill="#1A4B8C" font-size="9" font-weight="900" font-family="Arial Black">NFC</text><text x="100" y="162" text-anchor="middle" fill="#FFD700" font-size="8" font-family="Arial,sans-serif">RIYADH · 1955</text></svg></div><div class="club-name">Al Nassr</div></div></div>
      <div class="col-6 col-sm-4 col-md-3 col-lg-2"><div class="club-card" style="--club-color:#CC0000;"><div class="club-logo"><svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><circle cx="100" cy="100" r="92" fill="#CC0000" stroke="#fff" stroke-width="5"/><circle cx="100" cy="100" r="76" fill="none" stroke="#FFD700" stroke-width="2"/><text x="100" y="68" text-anchor="middle" fill="#fff" font-size="13" font-weight="900" font-family="Arial Black,sans-serif" letter-spacing="2">الأهلي</text><text x="100" y="86" text-anchor="middle" fill="#FFD700" font-size="9" font-family="Arial,sans-serif">AL AHLY SC</text><path d="M100 95 L108 115 L128 115 L113 127 L119 147 L100 135 L81 147 L87 127 L72 115 L92 115 Z" fill="#FFD700"/><text x="100" y="165" text-anchor="middle" fill="#fff" font-size="8" font-family="Arial,sans-serif">CAIRO · 1907</text></svg></div><div class="club-name">Al Ahly</div></div></div>
    </div>
  </div>
</section>

<section style="background:var(--dark);padding:70px 0;border-top:1px solid var(--border);">
  <div class="container">
    <p class="section-label">Why Choose Us</p>
    <h2 class="section-title">The Sport Clothes Difference</h2>
    <div class="section-line"></div>
    <div class="row g-4 mt-2 text-center">
      <div class="col-md-3 col-6"><div style="font-size:2.5rem;margin-bottom:1rem;">&#9889;</div><h5 style="font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:2px;color:#fff;font-size:0.9rem;text-transform:uppercase;">Performance Fabric</h5><p style="color:var(--muted);font-size:0.82rem;line-height:1.7;margin-top:0.5rem;">Advanced moisture-wicking technology keeps you dry during the most intense training sessions.</p></div>
      <div class="col-md-3 col-6"><div style="font-size:2.5rem;margin-bottom:1rem;">&#127942;</div><h5 style="font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:2px;color:#fff;font-size:0.9rem;text-transform:uppercase;">Official Licensed</h5><p style="color:var(--muted);font-size:0.82rem;line-height:1.7;margin-top:0.5rem;">Every kit is 100% officially licensed. Authentic designs, authentic quality — guaranteed.</p></div>
      <div class="col-md-3 col-6"><div style="font-size:2.5rem;margin-bottom:1rem;">&#128666;</div><h5 style="font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:2px;color:#fff;font-size:0.9rem;text-transform:uppercase;">Free Delivery</h5><p style="color:var(--muted);font-size:0.82rem;line-height:1.7;margin-top:0.5rem;">Free shipping on all orders. Fast delivery straight to your door, anywhere in Egypt.</p></div>
      <div class="col-md-3 col-6"><div style="font-size:2.5rem;margin-bottom:1rem;">&#128260;</div><h5 style="font-family:'Rajdhani',sans-serif;font-weight:700;letter-spacing:2px;color:#fff;font-size:0.9rem;text-transform:uppercase;">Easy Returns</h5><p style="color:var(--muted);font-size:0.82rem;line-height:1.7;margin-top:0.5rem;">Not satisfied? Return within 30 days, no questions asked. Your satisfaction is our priority.</p></div>
    </div>
  </div>
</section>

@if(session('success'))
<div class="container mt-4"><div class="alert-sp-success">&#10003; {{ session('success') }}</div></div>
@endif

{{-- PRODUCTS --}}
<section class="products-section flex-grow-1" id="products">
  <div class="container">
    <p class="section-label">Latest Arrivals</p>
    <h2 class="section-title">New Collection</h2>
    <div class="section-line"></div>
    <div class="row g-4">

      {{-- REAL MADRID --}}
      <div class="col-12 col-sm-6 col-md-4 col-lg-3"><div class="sp-card">
        <div class="sp-card-img-wrap" style="background:linear-gradient(160deg,#001f5b,#003399);display:flex;align-items:center;justify-content:center;padding:8px;">
          <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
            <defs><clipPath id="rm-b"><path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z"/></clipPath></defs>
            <path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z" fill="#FFFFFF" stroke="#e8e8e8" stroke-width="1"/>
            <path d="M40 55 Q40 45 55 42 L80 38 L80 95 L45 95 L25 85 Z" fill="#FFFFFF"/>
            <path d="M120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L120 95 Z" fill="#FFFFFF"/>
            <path d="M80 38 Q100 55 120 38 L120 95 L80 95 Z" fill="#00529F"/>
            <path d="M80 38 Q100 55 120 38" stroke="#FEBE10" stroke-width="3" fill="none"/>
            <line x1="25" y1="72" x2="45" y2="82" stroke="#FEBE10" stroke-width="2.5"/>
            <line x1="28" y1="65" x2="48" y2="75" stroke="#FEBE10" stroke-width="2.5"/>
            <line x1="31" y1="58" x2="51" y2="68" stroke="#FEBE10" stroke-width="2.5"/>
            <line x1="175" y1="72" x2="155" y2="82" stroke="#FEBE10" stroke-width="2.5"/>
            <line x1="172" y1="65" x2="152" y2="75" stroke="#FEBE10" stroke-width="2.5"/>
            <line x1="169" y1="58" x2="149" y2="68" stroke="#FEBE10" stroke-width="2.5"/>
            <circle cx="75" cy="135" r="22" fill="#00529F" stroke="#FEBE10" stroke-width="2"/>
            <path d="M65 128 L68 122 L71 128 L75 118 L79 128 L82 122 L85 128 L83 131 L67 131 Z" fill="#FEBE10"/>
            <text x="75" y="145" text-anchor="middle" fill="#FEBE10" font-size="7" font-weight="900" font-family="Arial">REAL MADRID</text>
            <text x="130" y="148" text-anchor="middle" fill="#bbb" font-size="13" font-weight="700" font-family="Arial">Emirates</text>
            <text x="100" y="200" text-anchor="middle" fill="#ddd" font-size="50" font-weight="900" font-family="Arial Black" opacity="0.12">7</text>
          </svg>
        </div>
        <div class="sp-card-body d-flex flex-column">
          <p class="sp-card-club">Real Madrid</p>
          <h5 class="sp-card-title">Home Kit 2024/25</h5>
          <p class="sp-card-desc">Classic all-white with navy collar. Official Adidas performance jersey with Emirates sponsor.</p>
          <p class="sp-card-price">$89 <small>EGP</small></p>
          <div class="sp-card-actions mt-auto"><a href="{{ route('cart.index') }}" class="btn-sp-primary flex-grow-1">Add to Cart</a></div>
        </div>
      </div></div>

      {{-- BARCELONA --}}
      <div class="col-12 col-sm-6 col-md-4 col-lg-3"><div class="sp-card">
        <div class="sp-card-img-wrap" style="background:linear-gradient(160deg,#003080,#004D98);display:flex;align-items:center;justify-content:center;padding:8px;">
          <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
            <defs><clipPath id="barca-b"><path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z"/></clipPath></defs>
            <path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z" fill="#004D98"/>
            <rect x="25" y="38" width="22" height="182" fill="#A50044" clip-path="url(#barca-b)"/>
            <rect x="69" y="38" width="22" height="182" fill="#A50044" clip-path="url(#barca-b)"/>
            <rect x="113" y="38" width="22" height="182" fill="#A50044" clip-path="url(#barca-b)"/>
            <rect x="157" y="38" width="22" height="182" fill="#A50044" clip-path="url(#barca-b)"/>
            <path d="M40 55 Q40 45 55 42 L80 38 L80 95 L45 95 L25 85 Z" fill="#A50044"/>
            <path d="M120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L120 95 Z" fill="#004D98"/>
            <path d="M80 38 Q100 55 120 38 L120 95 L80 95 Z" fill="#FFCC00"/>
            <circle cx="75" cy="135" r="22" fill="#004D98" stroke="#FFCC00" stroke-width="2.5"/>
            <text x="75" y="130" text-anchor="middle" fill="#FFCC00" font-size="11" font-weight="900" font-family="Georgia">FCB</text>
            <text x="75" y="143" text-anchor="middle" fill="#fff" font-size="6.5" font-family="Arial">BARCELONA</text>
            <text x="128" y="148" text-anchor="middle" fill="#1DB954" font-size="14" font-weight="900" font-family="Arial Black">Spotify</text>
            <text x="100" y="200" text-anchor="middle" fill="#fff" font-size="50" font-weight="900" font-family="Arial Black" opacity="0.08">10</text>
          </svg>
        </div>
        <div class="sp-card-body d-flex flex-column">
          <p class="sp-card-club">FC Barcelona</p>
          <h5 class="sp-card-title">Home Kit 2024/25</h5>
          <p class="sp-card-desc">Iconic blaugrana vertical stripes. Official Nike Dri-FIT ADV jersey with Spotify sponsor.</p>
          <p class="sp-card-price">$89 <small>EGP</small></p>
          <div class="sp-card-actions mt-auto"><a href="{{ route('cart.index') }}" class="btn-sp-primary flex-grow-1">Add to Cart</a></div>
        </div>
      </div></div>

      {{-- LIVERPOOL --}}
      <div class="col-12 col-sm-6 col-md-4 col-lg-3"><div class="sp-card">
        <div class="sp-card-img-wrap" style="background:linear-gradient(160deg,#8B0000,#C8102E);display:flex;align-items:center;justify-content:center;padding:8px;">
          <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
            <defs><clipPath id="lfc-b"><path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z"/></clipPath></defs>
            <path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z" fill="#C8102E"/>
            <line x1="55" y1="38" x2="55" y2="220" stroke="#b00020" stroke-width="8" clip-path="url(#lfc-b)"/>
            <line x1="75" y1="38" x2="75" y2="220" stroke="#b00020" stroke-width="8" clip-path="url(#lfc-b)"/>
            <line x1="95" y1="38" x2="95" y2="220" stroke="#b00020" stroke-width="8" clip-path="url(#lfc-b)"/>
            <line x1="115" y1="38" x2="115" y2="220" stroke="#b00020" stroke-width="8" clip-path="url(#lfc-b)"/>
            <line x1="135" y1="38" x2="135" y2="220" stroke="#b00020" stroke-width="8" clip-path="url(#lfc-b)"/>
            <line x1="155" y1="38" x2="155" y2="220" stroke="#b00020" stroke-width="8" clip-path="url(#lfc-b)"/>
            <path d="M40 55 Q40 45 55 42 L80 38 L80 95 L45 95 L25 85 Z" fill="#C8102E" stroke="#00B2A9" stroke-width="3"/>
            <path d="M120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L120 95 Z" fill="#C8102E" stroke="#00B2A9" stroke-width="3"/>
            <path d="M80 38 Q100 55 120 38 L120 95 L80 95 Z" fill="#C8102E" stroke="#00B2A9" stroke-width="2.5"/>
            <circle cx="75" cy="132" r="22" fill="#C8102E" stroke="#FFD700" stroke-width="2.5"/>
            <ellipse cx="75" cy="122" rx="10" ry="12" fill="#FFD700"/>
            <ellipse cx="75" cy="113" rx="7" ry="6" fill="#FFD700"/>
            <path d="M82 112 L89 109 L85 115 Z" fill="#FFD700"/>
            <text x="75" y="148" text-anchor="middle" fill="#FFD700" font-size="7.5" font-weight="900" font-family="Arial">LFC</text>
            <rect x="95" y="138" width="60" height="12" rx="2" fill="#FFD700"/>
            <text x="125" y="147" text-anchor="middle" fill="#C8102E" font-size="5.5" font-weight="900" font-family="Arial">Standard Chartered</text>
            <text x="100" y="200" text-anchor="middle" fill="#fff" font-size="50" font-weight="900" font-family="Arial Black" opacity="0.1">11</text>
          </svg>
        </div>
        <div class="sp-card-body d-flex flex-column">
          <p class="sp-card-club">Liverpool FC</p>
          <h5 class="sp-card-title">Home Kit 2024/25</h5>
          <p class="sp-card-desc">All-red with teal trim on collar and sleeves. Nike Dri-FIT with Standard Chartered sponsor.</p>
          <p class="sp-card-price">$85 <small>EGP</small></p>
          <div class="sp-card-actions mt-auto"><a href="{{ route('cart.index') }}" class="btn-sp-primary flex-grow-1">Add to Cart</a></div>
        </div>
      </div></div>

      {{-- MAN CITY --}}
      <div class="col-12 col-sm-6 col-md-4 col-lg-3"><div class="sp-card">
        <div class="sp-card-img-wrap" style="background:linear-gradient(160deg,#4a8fb5,#6CABDD);display:flex;align-items:center;justify-content:center;padding:8px;">
          <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
            <defs><clipPath id="mcfc-b"><path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z"/></clipPath></defs>
            <path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z" fill="#6CABDD"/>
            <rect x="25" y="38" width="28" height="182" fill="#fff" opacity="0.3" clip-path="url(#mcfc-b)"/>
            <rect x="147" y="38" width="28" height="182" fill="#fff" opacity="0.3" clip-path="url(#mcfc-b)"/>
            <path d="M40 55 Q40 45 55 42 L80 38 L80 95 L45 95 L25 85 Z" fill="#6CABDD" stroke="#fff" stroke-width="2.5"/>
            <path d="M120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L120 95 Z" fill="#6CABDD" stroke="#fff" stroke-width="2.5"/>
            <path d="M80 38 Q100 55 120 38 L120 95 L80 95 Z" fill="#fff"/>
            <circle cx="75" cy="132" r="22" fill="#fff" stroke="#6CABDD" stroke-width="2"/>
            <circle cx="75" cy="132" r="16" fill="#6CABDD"/>
            <path d="M65 136 Q75 126 85 136 L82 142 Q75 138 68 142 Z" fill="#fff"/>
            <path d="M70 126 L70 118 L75 115 L80 118 L80 126" fill="none" stroke="#fff" stroke-width="2.5"/>
            <line x1="70" y1="122" x2="80" y2="122" stroke="#fff" stroke-width="2"/>
            <text x="75" y="150" text-anchor="middle" fill="#6CABDD" font-size="6" font-weight="900" font-family="Arial">MAN CITY</text>
            <text x="128" y="148" text-anchor="middle" fill="#fff" font-size="12" font-weight="900" font-family="Arial Black">Puma</text>
            <text x="100" y="200" text-anchor="middle" fill="#fff" font-size="50" font-weight="900" font-family="Arial Black" opacity="0.1">17</text>
          </svg>
        </div>
        <div class="sp-card-body d-flex flex-column">
          <p class="sp-card-club">Manchester City</p>
          <h5 class="sp-card-title">Home Kit 2024/25</h5>
          <p class="sp-card-desc">Sky blue with white collar and side panels. Official Puma jersey — worn by champions.</p>
          <p class="sp-card-price">$85 <small>EGP</small></p>
          <div class="sp-card-actions mt-auto"><a href="{{ route('cart.index') }}" class="btn-sp-primary flex-grow-1">Add to Cart</a></div>
        </div>
      </div></div>

      {{-- AC MILAN --}}
      <div class="col-12 col-sm-6 col-md-4 col-lg-3"><div class="sp-card">
        <div class="sp-card-img-wrap" style="background:linear-gradient(160deg,#111,#222);display:flex;align-items:center;justify-content:center;padding:8px;">
          <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
            <defs><clipPath id="acm-b"><path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z"/></clipPath></defs>
            <path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z" fill="#FB090B"/>
            <rect x="25" y="38" width="26" height="182" fill="#000" clip-path="url(#acm-b)"/>
            <rect x="77" y="38" width="26" height="182" fill="#000" clip-path="url(#acm-b)"/>
            <rect x="129" y="38" width="26" height="182" fill="#000" clip-path="url(#acm-b)"/>
            <path d="M40 55 Q40 45 55 42 L80 38 L80 95 L45 95 L25 85 Z" fill="#000"/>
            <path d="M120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L120 95 Z" fill="#FB090B"/>
            <path d="M80 38 Q100 55 120 38 L120 95 L80 95 Z" fill="#000" stroke="#FFD700" stroke-width="1.5"/>
            <ellipse cx="75" cy="132" rx="22" ry="24" fill="#000" stroke="#FFD700" stroke-width="2.5"/>
            <text x="75" y="127" text-anchor="middle" fill="#FB090B" font-size="12" font-weight="900" font-family="Georgia">ACM</text>
            <text x="75" y="140" text-anchor="middle" fill="#FFD700" font-size="6.5" font-family="Arial" letter-spacing="1">MILAN 1899</text>
            <text x="128" y="148" text-anchor="middle" fill="#FFD700" font-size="12" font-weight="900" font-family="Arial Black">BitMEX</text>
            <text x="100" y="200" text-anchor="middle" fill="#FB090B" font-size="50" font-weight="900" font-family="Arial Black" opacity="0.15">9</text>
          </svg>
        </div>
        <div class="sp-card-body d-flex flex-column">
          <p class="sp-card-club">AC Milan</p>
          <h5 class="sp-card-title">Home Kit 2024/25</h5>
          <p class="sp-card-desc">Iconic red and black vertical stripes. Official Puma jersey — the most recognizable kit in Serie A.</p>
          <p class="sp-card-price">$85 <small>EGP</small></p>
          <div class="sp-card-actions mt-auto"><a href="{{ route('cart.index') }}" class="btn-sp-primary flex-grow-1">Add to Cart</a></div>
        </div>
      </div></div>

      {{-- ARSENAL --}}
      <div class="col-12 col-sm-6 col-md-4 col-lg-3"><div class="sp-card">
        <div class="sp-card-img-wrap" style="background:linear-gradient(160deg,#9B0000,#EF0107);display:flex;align-items:center;justify-content:center;padding:8px;">
          <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
            <defs><clipPath id="afc-b"><path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z"/></clipPath></defs>
            <path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z" fill="#EF0107"/>
            <path d="M40 55 Q40 45 55 42 L80 38 L80 95 L45 95 L25 85 Z" fill="#EF0107" stroke="#fff" stroke-width="2"/>
            <path d="M120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L120 95 Z" fill="#EF0107" stroke="#fff" stroke-width="2"/>
            <path d="M80 38 Q100 55 120 38 L120 95 L80 95 Z" fill="#EF0107" stroke="#fff" stroke-width="2"/>
            <rect x="45" y="95" width="18" height="125" fill="#fff" opacity="0.12" clip-path="url(#afc-b)"/>
            <rect x="137" y="95" width="18" height="125" fill="#fff" opacity="0.12" clip-path="url(#afc-b)"/>
            <circle cx="75" cy="130" r="22" fill="#EF0107" stroke="#fff" stroke-width="2.5"/>
            <rect x="53" y="118" width="44" height="10" rx="4" fill="#fff"/>
            <circle cx="62" cy="136" r="7" fill="#fff" stroke="#EF0107" stroke-width="1.5"/>
            <circle cx="62" cy="136" r="3" fill="#EF0107"/>
            <circle cx="88" cy="136" r="7" fill="#fff" stroke="#EF0107" stroke-width="1.5"/>
            <circle cx="88" cy="136" r="3" fill="#EF0107"/>
            <rect x="55" y="112" width="10" height="6" rx="2" fill="#fff"/>
            <text x="75" y="150" text-anchor="middle" fill="#fff" font-size="6.5" font-weight="900" font-family="Arial" letter-spacing="1">ARSENAL FC</text>
            <text x="128" y="148" text-anchor="middle" fill="#fff" font-size="11" font-weight="900" font-family="Arial Black">Adidas</text>
            <text x="100" y="200" text-anchor="middle" fill="#fff" font-size="50" font-weight="900" font-family="Arial Black" opacity="0.1">8</text>
          </svg>
        </div>
        <div class="sp-card-body d-flex flex-column">
          <p class="sp-card-club">Arsenal FC</p>
          <h5 class="sp-card-title">Home Kit 2024/25</h5>
          <p class="sp-card-desc">Classic all-red with white trim. Official Adidas jersey — the Gunners' iconic home colours.</p>
          <p class="sp-card-price">$85 <small>EGP</small></p>
          <div class="sp-card-actions mt-auto"><a href="{{ route('cart.index') }}" class="btn-sp-primary flex-grow-1">Add to Cart</a></div>
        </div>
      </div></div>

      {{-- AL NASSR --}}
      <div class="col-12 col-sm-6 col-md-4 col-lg-3"><div class="sp-card">
        <div class="sp-card-img-wrap" style="background:linear-gradient(160deg,#0a2a6e,#1A4B8C);display:flex;align-items:center;justify-content:center;padding:8px;">
          <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
            <defs><clipPath id="nassr-b"><path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z"/></clipPath></defs>
            <path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z" fill="#1A4B8C"/>
            <rect x="25" y="38" width="175" height="60" fill="#FFD700" clip-path="url(#nassr-b)"/>
            <path d="M40 55 Q40 45 55 42 L80 38 L80 95 L45 95 L25 85 Z" fill="#FFD700"/>
            <path d="M120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L120 95 Z" fill="#FFD700"/>
            <path d="M80 38 Q100 55 120 38 L120 95 L80 95 Z" fill="#FFD700"/>
            <circle cx="75" cy="140" r="22" fill="#1A4B8C" stroke="#FFD700" stroke-width="2.5"/>
            <path d="M63 133 L75 120 L87 133 L83 137 L79 133 L75 128 L71 133 L67 137 Z" fill="#FFD700"/>
            <text x="75" y="150" text-anchor="middle" fill="#FFD700" font-size="7" font-weight="900" font-family="Arial">النصر</text>
            <text x="75" y="160" text-anchor="middle" fill="#fff" font-size="5.5" font-family="Arial">AL NASSR FC</text>
            <text x="128" y="148" text-anchor="middle" fill="#FFD700" font-size="11" font-weight="900" font-family="Arial Black">Noon</text>
            <text x="100" y="200" text-anchor="middle" fill="#FFD700" font-size="50" font-weight="900" font-family="Arial Black" opacity="0.12">7</text>
          </svg>
        </div>
        <div class="sp-card-body d-flex flex-column">
          <p class="sp-card-club">Al Nassr FC</p>
          <h5 class="sp-card-title">Home Kit 2024/25</h5>
          <p class="sp-card-desc">Blue and gold — the colours of champions. Official jersey worn by Cristiano Ronaldo.</p>
          <p class="sp-card-price">$79 <small>EGP</small></p>
          <div class="sp-card-actions mt-auto"><a href="{{ route('cart.index') }}" class="btn-sp-primary flex-grow-1">Add to Cart</a></div>
        </div>
      </div></div>

      {{-- AL AHLY --}}
      <div class="col-12 col-sm-6 col-md-4 col-lg-3"><div class="sp-card">
        <div class="sp-card-img-wrap" style="background:linear-gradient(160deg,#8B0000,#CC0000);display:flex;align-items:center;justify-content:center;padding:8px;">
          <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
            <defs><clipPath id="ahly-b"><path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z"/></clipPath></defs>
            <path d="M40 55 Q40 45 55 42 L80 38 Q100 55 120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L155 220 L45 220 L45 95 L25 85 Z" fill="#CC0000"/>
            <path d="M40 55 Q40 45 55 42 L80 38 L80 95 L45 95 L25 85 Z" fill="#CC0000" stroke="#fff" stroke-width="2"/>
            <path d="M120 38 L145 42 Q160 45 160 55 L175 85 L155 95 L120 95 Z" fill="#CC0000" stroke="#fff" stroke-width="2"/>
            <path d="M80 38 Q100 55 120 38 L120 95 L80 95 Z" fill="#CC0000" stroke="#fff" stroke-width="2"/>
            <rect x="45" y="95" width="110" height="4" fill="#fff" opacity="0.4"/>
            <circle cx="75" cy="135" r="22" fill="#CC0000" stroke="#FFD700" stroke-width="2.5"/>
            <path d="M75 115 L79 127 L92 127 L82 134 L86 147 L75 140 L64 147 L68 134 L58 127 L71 127 Z" fill="#FFD700"/>
            <text x="75" y="155" text-anchor="middle" fill="#fff" font-size="7" font-weight="900" font-family="Arial">الأهلي</text>
            <text x="75" y="165" text-anchor="middle" fill="#FFD700" font-size="5.5" font-family="Arial">AL AHLY SC</text>
            <text x="128" y="148" text-anchor="middle" fill="#FFD700" font-size="10" font-weight="900" font-family="Arial Black">Vodafone</text>
            <text x="100" y="200" text-anchor="middle" fill="#fff" font-size="50" font-weight="900" font-family="Arial Black" opacity="0.1">10</text>
          </svg>
        </div>
        <div class="sp-card-body d-flex flex-column">
          <p class="sp-card-club">Al Ahly SC</p>
          <h5 class="sp-card-title">Home Kit 2024/25</h5>
          <p class="sp-card-desc">All-red with gold star badge. The most decorated club in Africa — wear the legend.</p>
          <p class="sp-card-price">$75 <small>EGP</small></p>
          <div class="sp-card-actions mt-auto"><a href="{{ route('cart.index') }}" class="btn-sp-primary flex-grow-1">Add to Cart</a></div>
        </div>
      </div></div>

      {{-- DB PRODUCTS --}}
      @foreach($clothes as $cloth)
      @if(!$cloth->image) @continue @endif
      <div class="col-12 col-sm-6 col-md-4 col-lg-3"><div class="sp-card">
        <div class="sp-card-img-wrap">
          <img src="{{ asset('storage/' . $cloth->image) }}" alt="{{ $cloth->name }}">
          <span class="sp-card-badge">New</span>
        </div>
        <div class="sp-card-body d-flex flex-column">
          <p class="sp-card-club">{{ $cloth->category->name ?? 'Collection' }}</p>
          <h5 class="sp-card-title">{{ $cloth->name }}</h5>
          <p class="sp-card-desc">{{ Str::limit($cloth->description, 65) }}</p>
          <p class="sp-card-price">${{ $cloth->price }} <small>EGP</small></p>
          <div class="sp-card-actions mt-auto">
            <a href="/details/{{ $cloth->id }}" class="btn-sp-outline flex-grow-1">Details</a>
            <a href="{{ url('/cart/add/'.$cloth->id) }}" class="btn-sp-primary flex-grow-1">Add to Cart</a>
          </div>
        </div>
      </div></div>
      @endforeach

    </div>
  </div>
</section>

<footer class="sp-footer mt-auto">
  <div class="sp-footer-brand">SPORT <span>CLOTHES</span></div>
  <p style="margin-bottom:0.4rem;">Official Licensed Club Sportswear &nbsp;&middot;&nbsp; Premium Performance Gear</p>
  <p>&#169; 2026 Sport Clothes &nbsp;&middot;&nbsp; All Rights Reserved</p>
</footer>

</body>
</html>
