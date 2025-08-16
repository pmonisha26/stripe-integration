<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Stripe Store')</title>
    
    <!-- Bootstrap 5.1.3 CSS (Lighter, more stable) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Stripe.js (Essential for payments) -->
    <script src="https://js.stripe.com/v3/"></script>
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        
        .navbar {
            background-color: #343a40;
        }
        
        .navbar-brand {
            color: white !important;
            font-weight: bold;
        }
        
        .card {
            border: 1px solid #dee2e6;
            margin-bottom: 1rem;
        }
        
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        
        .price {
            font-size: 1.25rem;
            font-weight: bold;
            color: #28a745;
        }
        
        .btn-buy {
            background-color: #007bff;
            border-color: #007bff;
        }
        
        .btn-buy:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        
        .product-details {
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.375rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        
        .payment-form {
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.375rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        
        .stripe-element {
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            padding: 0.75rem;
            background-color: white;
            min-height: 40px;
        }
        
        .stripe-element.StripeElement--focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .stripe-element.StripeElement--invalid {
            border-color: #dc3545;
        }
        
        /* Make Stripe Elements more visible */
        .StripeElement {
            background-color: white;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            min-height: 40px;
        }
        
        .StripeElement--focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .StripeElement--invalid {
            border-color: #dc3545;
        }
    </style>
</head>
<body>
    <!-- Simple Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('products.index') }}">
                Stripe Store
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('products.index') }}">Products</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap 5.1.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html> 