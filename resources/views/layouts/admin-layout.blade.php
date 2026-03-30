<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title') — Sport Clothes Admin</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="admin-wrap">

  <nav class="admin-sidebar">
    <div class="sidebar-brand">SPORT <span>CLOTHES</span></div>
    <div class="sidebar-label">Main Menu</div>
    <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">
      &#8962; &nbsp; Dashboard
    </a>
    <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
      &#9783; &nbsp; Categories
    </a>
    <a href="{{ route('clothes.index') }}" class="sidebar-link {{ request()->routeIs('clothes.*') ? 'active' : '' }}">
      &#9651; &nbsp; Products
    </a>
    <div class="mt-auto p-3">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn-sp-outline w-100" style="justify-content:center;">Logout</button>
      </form>
    </div>
  </nav>

  <main class="admin-main">
    <div class="admin-header">
      <div class="admin-title">@yield('title', 'Dashboard') <span>.</span></div>
    </div>
    @yield('content')
  </main>

</div>
</body>
</html>

