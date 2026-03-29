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
                        <a class="nav-link active" href="{{ route('home') }}" aria-current="page">Home
                            <span class="visually-hidden">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('cart.index')}}">Cart</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <div class="container my-5">

        <h3 class="mb-4">🛒 My Cart</h3>

        <div class="row">

            <div class="col-md-8">

    @foreach($cartItems as $item)

   
    <div class="card mb-3 shadow-sm p-3">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h5>{{ $item->jewelry->name }}</h5>
                <span class="text-muted">
                    Price: {{ $item->jewelry->price }} EGP
                </span>

               
                <div class="d-flex align-items-center gap-2 mt-2">

                   
                    <form action="{{ route('cart.decrease', $item->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-secondary">-</button>
                    </form>

                   
                    <span>{{ $item->quantity }}</span>

                    
                    <form action="{{ route('cart.increase', $item->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-secondary">+</button>
                    </form>

                </div>
            </div>

           
            <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm">
                    Delete
                </button>
            </form>

        </div>

    </div>

    @endforeach

</div>
            
            <div class="col-md-4">

                <div class="card shadow-sm p-3">

                    <h5 class="mb-3">Order Summary</h5>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        @php
                        $subtotal = 0;
                        @endphp

                        @foreach($cartItems as $item)
                        @php
                        $subtotal += $item->jewelry->price * $item->quantity;
                        @endphp
                        @endforeach

                        <span id="subtotal">{{ $subtotal }} EGP</span>

                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Quantity</span>
                        @php
                        $totalQty = 0;
                        @endphp

                        @foreach($cartItems as $item)
                        @php
                        $totalQty += $item->quantity;
                        @endphp
                        @endforeach

                        <span id="totalQty">{{ $totalQty }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Cost</span>
                        <span id="totalCost">{{ $subtotal }} EGP</span>
                    </div>


                    <div class="d-flex justify-content-between mb-3">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>

                    <hr>




                    <form action="{{ route('checkout') }}" method="POST">
                        @csrf

                        <input name="name" class="form-control mb-2" placeholder="Name">
                        <input name="phone" class="form-control mb-2" placeholder="Phone">
                        <textarea name="address" class="form-control mb-2" placeholder="Address"></textarea>

                        <button type="submit" class="btn btn-success w-100">
                            Checkout
                        </button>
                    </form>

                </div>


            </div>
        </div>

    </div>



    <footer class="mt-auto text-center p-3 bg-black text-white">Jewelry Shop 2026 @All rights reserved </footer>

    <script src="{{ asset('js/app.js') }}"></script>
   

</body>

</html>