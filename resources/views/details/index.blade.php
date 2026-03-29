<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="d-flex flex-column min-vh-100">
    <nav
        class="navbar navbar-expand-sm navbar-dark bg-black">
        <div class="container">
            <a class="navbar-brand" href="#">Jewelry Shop</a>
            <button
                class="navbar-toggler d-lg-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapsibleNavId"
                aria-controls="collapsibleNavId"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>


            <div class="d-flex my-2 my-lg-0">
                <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" aria-current="page">Home
                            <span class="visually-hidden">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('cart.index')}}">Cart</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>
    <div class="card container mt-5 p-5">

        <div class="container  ">

            <div class="row">


                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $jewelry->image) }}" alt="Image"
                        class="img-fluid rounded shadow w-100">
                </div>


                <div class="col-md-6">
                    <h2>{{ $jewelry->name }}</h2>

                    <h4 class="text-success">
                        {{ $jewelry->price }} EGP
                    </h4>

                    <p class="mt-3">
                        {{ $jewelry->description }}
                    </p>

                    <div class="d-grid gap-2 mt-4">

                        <a href="{{ url('/cart/add/'.$jewelry->id) }}" class="btn btn-primary">
                            Add to Cart
                        </a>

                        <a href="{{ route('home') }}" class="btn btn-outline-dark">
                            Back to Home
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </div>


    </div>

    <footer class="mt-auto text-center p-3 bg-black text-white">Jewelry Shop 2026 @All rights reserved </footer>
    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>