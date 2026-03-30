@extends('layouts.admin-layout')
@section('title', 'Dashboard')
@section('content')
<div class="row g-4 mb-4">
  <div class="col-md-4">
    <div style="background:var(--dark3);border:1px solid var(--border);border-top:3px solid var(--red);border-radius:10px;padding:1.5rem;">
      <p style="font-family:'Rajdhani',sans-serif;font-size:0.75rem;letter-spacing:3px;text-transform:uppercase;color:var(--muted);margin-bottom:0.5rem;">Categories</p>
      <p style="font-family:'Bebas Neue',sans-serif;font-size:2.5rem;color:#fff;margin:0;letter-spacing:2px;">Manage</p>
      <a href="{{ route('categories.index') }}" style="color:var(--red);font-size:0.85rem;font-family:'Rajdhani',sans-serif;letter-spacing:1px;text-decoration:none;">View All &#8594;</a>
    </div>
  </div>
  <div class="col-md-4">
    <div style="background:var(--dark3);border:1px solid var(--border);border-top:3px solid var(--red);border-radius:10px;padding:1.5rem;">
      <p style="font-family:'Rajdhani',sans-serif;font-size:0.75rem;letter-spacing:3px;text-transform:uppercase;color:var(--muted);margin-bottom:0.5rem;">Products</p>
      <p style="font-family:'Bebas Neue',sans-serif;font-size:2.5rem;color:#fff;margin:0;letter-spacing:2px;">Manage</p>
      <a href="{{ route('clothes.index') }}" style="color:var(--red);font-size:0.85rem;font-family:'Rajdhani',sans-serif;letter-spacing:1px;text-decoration:none;">View All &#8594;</a>
    </div>
  </div>
  <div class="col-md-4">
    <div style="background:var(--dark3);border:1px solid var(--border);border-top:3px solid var(--gold);border-radius:10px;padding:1.5rem;">
      <p style="font-family:'Rajdhani',sans-serif;font-size:0.75rem;letter-spacing:3px;text-transform:uppercase;color:var(--muted);margin-bottom:0.5rem;">Store</p>
      <p style="font-family:'Bebas Neue',sans-serif;font-size:2.5rem;color:#fff;margin:0;letter-spacing:2px;">Live</p>
      <a href="{{ route('home') }}" style="color:var(--gold);font-size:0.85rem;font-family:'Rajdhani',sans-serif;letter-spacing:1px;text-decoration:none;">Visit Store &#8594;</a>
    </div>
  </div>
</div>
@endsection

