<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="container">
        <div class="row">
           
            <nav class="col-md-3 d-md-block bg-light sidebar py-4">
                <h4 class="text-center">Jewelry Shop Admin</h4>
                <ul class="nav flex-column px-3">
                    <li class="nav-item"><a href="{{route('home')}}"
                            class="nav-link">Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('categories.index') }}"
                            class="nav-link">Categories</a></li>
                    <li class="nav-item"><a href="{{ route('jewelries.index') }}"
                            class="nav-link">Jewelries</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-danger mt-3">Logout</button>
                        </form>
                    </li>
                </ul>
            </nav>


           
            <main class="col-md-9 py-4">
                @yield('content')
            </main>
        </div>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>