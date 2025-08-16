@extends('layouts.app')

@section('title', 'Products')

@section('content')
<h1 class="mb-4">Our Products</h1>

<div class="row">
    @foreach($products as $product)
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                @if($product->image && file_exists(public_path('images/products/' . $product->image)))
                    <img src="{{ asset('images/products/' . $product->image) }}" 
                         class="img-fluid" alt="{{ $product->name }}" style="max-height: 100%; object-fit: contain;">
                @else
                    <div class="text-center text-muted">
                        <div style="font-size: 3rem; margin-bottom: 0.5rem;">📦</div>
                        <small>{{ $product->name }}</small>
                    </div>
                @endif
            </div>
            
            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                
                <div class="d-flex justify-content-between align-items-center">
                    <span class="price">{{ $product->formatted_price }}</span>
                    <a href="{{ route('products.show', $product) }}" 
                       class="btn btn-primary btn-buy">
                        Buy Now
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection 