<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $cloth->name }} — Sport Clothes</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="sp-nav navbar navbar-expand-md">
  <div class="container">
    <a class="sp-brand" href="{{ route('home') }}">SPORT <span>CLOTHES</span></a>
    <button class="navbar-toggler border-0 ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#detNav">
      <span style="color:#fff;font-size:1.5rem;">&#9776;</span>
    </button>
    <div class="collapse navbar-collapse" id="detNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link btn-cart ms-2" href="{{ route('cart.index') }}">&#128722; Cart</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5 flex-grow-1">
  <div class="details-wrap">
    <div class="row g-0">
      <div class="col-md-6">
        <img src="{{ asset('storage/' . $cloth->image) }}" alt="{{ $cloth->name }}" class="details-img">
      </div>
      <div class="col-md-6 p-4 p-md-5 d-flex flex-column justify-content-center">
        <p style="font-family:'Rajdhani',sans-serif;font-size:0.8rem;letter-spacing:3px;text-transform:uppercase;color:var(--red);margin-bottom:0.5rem;">
          {{ $cloth->category->name ?? 'Collection' }}
        </p>
        <h1 style="font-family:'Bebas Neue',sans-serif;font-size:3rem;letter-spacing:4px;color:#fff;line-height:1;margin-bottom:1rem;">
          {{ $cloth->name }}
        </h1>
        <div style="width:40px;height:3px;background:var(--red);margin-bottom:1.5rem;"></div>
        <p style="color:var(--muted);line-height:1.8;font-size:0.95rem;margin-bottom:2rem;">
          {{ $cloth->description }}
        </p>
        <div style="font-family:'Bebas Neue',sans-serif;font-size:3rem;color:var(--gold);letter-spacing:3px;margin-bottom:2rem;">
          {{ $cloth->price }} <span style="font-size:1.2rem;color:var(--muted);">EGP</span>
        </div>
        <div class="d-flex flex-column gap-2" style="max-width:320px;">
          <a href="{{ url('/cart/add/'.$cloth->id) }}" class="btn-sp-primary" style="justify-content:center;padding:0.9rem;font-size:1rem;">
            &#128722; Add to Cart
          </a>
          <a href="{{ route('home') }}" class="btn-sp-outline" style="justify-content:center;padding:0.9rem;">
            &#8592; Back to Collection
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="sp-footer mt-auto">
  <div class="sp-footer-brand">SPORT <span>CLOTHES</span></div>
  <p>Official Licensed Club Sportswear &nbsp;&middot;&nbsp; 2026 &nbsp;&middot;&nbsp; All Rights Reserved</p>
</footer>
</body>
</html>

