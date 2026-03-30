<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart — Sport Clothes</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="sp-nav navbar navbar-expand-md">
  <div class="container">
    <a class="sp-brand" href="{{ route('home') }}">SPORT <span>CLOTHES</span></a>
    <button class="navbar-toggler border-0 ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#cartNav">
      <span style="color:#fff;font-size:1.5rem;">&#9776;</span>
    </button>
    <div class="collapse navbar-collapse" id="cartNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link active btn-cart ms-2" href="{{ route('cart.index') }}">&#128722; Cart</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5 flex-grow-1">
  <p class="section-label" style="text-align:left;">Your Order</p>
  <h2 class="section-title" style="text-align:left;font-size:2rem;">Shopping Cart</h2>
  <div class="section-line" style="margin:0.5rem 0 2rem;"></div>

  @if($cartItems->isEmpty())
  <div style="text-align:center;padding:5rem 0;color:var(--muted);">
    <div style="font-size:4rem;margin-bottom:1rem;">&#128722;</div>
    <p style="font-family:'Rajdhani',sans-serif;letter-spacing:2px;font-size:1rem;">Your cart is empty</p>
    <a href="{{ route('home') }}" class="btn-sp-primary mt-3" style="display:inline-flex;">Continue Shopping</a>
  </div>
  @else
  <div class="row g-4">
    <div class="col-lg-8">
      @foreach($cartItems as $item)
      <div class="cart-item">
        <div>
          <div class="cart-item-name">{{ $item->clothes->name }}</div>
          <div class="cart-item-price">{{ $item->clothes->price }} EGP each</div>
          <div class="qty-wrap">
            <form action="{{ route('cart.decrease', $item->id) }}" method="POST">
              @csrf <button class="qty-btn" type="submit">&#8722;</button>
            </form>
            <span class="qty-num">{{ $item->quantity }}</span>
            <form action="{{ route('cart.increase', $item->id) }}" method="POST">
              @csrf <button class="qty-btn" type="submit">&#43;</button>
            </form>
          </div>
        </div>
        <div style="text-align:right;">
          <div style="font-family:'Bebas Neue',sans-serif;font-size:1.3rem;color:var(--gold);letter-spacing:2px;">
            {{ $item->clothes->price * $item->quantity }} EGP
          </div>
          <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="mt-2">
            @csrf @method('DELETE')
            <button type="submit" style="background:none;border:1px solid #333;color:#f66;border-radius:5px;padding:4px 12px;font-size:0.8rem;cursor:pointer;font-family:'Rajdhani',sans-serif;letter-spacing:1px;">
              Remove
            </button>
          </form>
        </div>
      </div>
      @endforeach
    </div>

    <div class="col-lg-4">
      @php
        $subtotal = 0; $totalQty = 0;
        foreach($cartItems as $item) {
          $subtotal += $item->clothes->price * $item->quantity;
          $totalQty += $item->quantity;
        }
      @endphp
      <div class="cart-summary">
        <div class="cart-summary-title">Order Summary</div>
        <div class="summary-row"><span>Items ({{ $totalQty }})</span><span>{{ $subtotal }} EGP</span></div>
        <div class="summary-row"><span>Shipping</span><span style="color:#5dde8a;">Free</span></div>
        <div class="summary-total">
          <span>Total</span><span>{{ $subtotal }} EGP</span>
        </div>
        <form action="{{ route('checkout') }}" method="POST" class="mt-3">
          @csrf
          <input name="name" class="sp-input mb-2" placeholder="Full Name">
          <input name="phone" class="sp-input mb-2" placeholder="Phone Number">
          <textarea name="address" class="sp-input mb-3" placeholder="Delivery Address" rows="2" style="resize:none;"></textarea>
          <button type="submit" class="btn-sp-gold w-100" style="justify-content:center;padding:0.8rem;font-size:1rem;">
            Checkout &#8594;
          </button>
        </form>
      </div>
    </div>
  </div>
  @endif
</div>

<footer class="sp-footer mt-auto">
  <div class="sp-footer-brand">SPORT <span>CLOTHES</span></div>
  <p>Official Licensed Club Sportswear &nbsp;&middot;&nbsp; 2026 &nbsp;&middot;&nbsp; All Rights Reserved</p>
</footer>
</body>
</html>

