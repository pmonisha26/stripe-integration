@extends('layouts.app')

@section('title', 'Payment Successful')

@section('content')
<div class="text-center">
    <h1 class="text-success">Payment Successful!</h1>
    <p class="lead">Thank you for your purchase!</p>
    
    <div class="card mb-4">
        <div class="card-body">
            <h5>Order Details:</h5>
            <p><strong>Product:</strong> {{ $product->name }}</p>
            <p><strong>Amount:</strong> {{ $product->formatted_price }}</p>
            <p><strong>Order ID:</strong> #ORD-{{ time() }}</p>
        </div>
    </div>
    
    <a href="{{ route('products.index') }}" class="btn btn-primary">
        Continue Shopping
    </a>
</div>
@endsection 