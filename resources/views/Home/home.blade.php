<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-sm navbar-dark bg-black">
    <div class="container">

        <a class="navbar-brand" href="#">Jewelry Shop</a>

      
        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

     
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="#">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cart.index') }}">Cart</a>
                </li>

            </ul>

        </div>

    </div>
</nav>
    <header style="background-color: lightblue;"  class="  container-fluid  p-5 text-center">
        <h1 class="text-center">Welcome to Jewelry Shop</h1>
        <p class="text-center fs-5 text-muted">Discover our exquisite collection of jewelry, crafted with precision and passion. From timeless classics to contemporary designs, we offer a wide range of pieces to suit every style and occasion. Explore our selection and find the perfect jewelry to elevate your look.</p>
    </header>
    <section class="container mt-5 p-3">
    
    <div class="row g-4">

        @foreach($jewelries as $jewelry)

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">

            <div class="card h-100 shadow-sm">

                <img 
                    class="card-img-top" 
                    src="{{ asset('storage/' . $jewelry->image) }}" 
                    alt="Title"
                    style="height: 220px; object-fit: cover;"
                />

                <div class="card-body d-flex flex-column">

                    <h5 class="card-title">{{ $jewelry->name }}</h5>

                    <p class="card-text text-muted">
                        {{ Str::limit($jewelry->description, 60) }}
                    </p>

                    <p class="fw-bold">${{ $jewelry->price }}</p>

                    <div class="mt-auto d-flex flex-column gap-2">

                        <a href="/details/{{ $jewelry->id }}" class="btn btn-primary w-100">
                            View Details
                        </a>

                        <a href="{{ url('/cart/add/'.$jewelry->id) }}" class="btn btn-success w-100">
                            Add to Cart
                        </a>

                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</section>
@if(session('success'))
    <div class="alert alert-success text-center">
        {{ session('success') }}
    </div>
@endif




    
    </section>




    <footer class="mt-auto text-center p-3 bg-black text-white" >Jewelry Shop 2026  @All rights reserved </footer>


    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>