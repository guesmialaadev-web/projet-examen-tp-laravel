@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="page-header">
    <h1><i class="bi bi-flower1"></i> {{ $category->name }}</h1>
    <p class="text-muted">{{ $category->description }}</p>
</div>

<div class="row">
    @forelse($category->products as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($product->image)
                    <img src="{{ $product->image_url ?? $product->image }}" class="card-img-top product-image" alt="{{ $product->name }}" style="height: 280px; object-fit: cover;">
                @else
                    <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 280px; background: linear-gradient(135deg, #ffe5f0 0%, #ffb3d1 100%);">
                        <i class="bi bi-image text-white" style="font-size: 4rem; opacity: 0.5;"></i>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                    <p class="card-text flex-grow-1 text-muted small">{{ Str::limit($product->description, 80) }}</p>
                    <div class="mb-3">
                        @if($product->stock > 0)
                            <span class="badge bg-success">✓ En stock</span>
                        @else
                            <span class="badge bg-danger">Rupture de stock</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <h4 class="mb-0 text-primary fw-bold">{{ number_format($product->price, 2) }} DT</h4>
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($product->stock > 0)
                                <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Aucun produit dans cette catégorie.
            </div>
        </div>
    @endforelse
</div>

<a href="{{ route('categories.index') }}" class="btn btn-outline-primary mt-3">
    <i class="bi bi-arrow-left"></i> Retour aux catégories
</a>
@endsection

