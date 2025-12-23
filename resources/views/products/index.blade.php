@extends('layouts.app')

@section('title', 'Produits')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-sparkles"></i> Nos Produits Beauté</h1>
    <p class="text-muted">Découvrez notre sélection de produits cosmétiques de qualité</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    @forelse($products as $product)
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
                    <div class="mb-2">
                        <span class="badge bg-primary mb-2">{{ $product->category->name }}</span>
                        @if($product->stock > 0)
                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> En stock</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Rupture</span>
                        @endif
                    </div>
                    <h5 class="card-title fw-bold mb-2" style="min-height: 3rem; display: flex; align-items: center;">
                        {{ $product->name }}
                    </h5>
                    <p class="card-text flex-grow-1 text-muted small mb-3" style="line-height: 1.6;">
                        {{ Str::limit($product->description, 80) }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                        <div>
                            <span class="text-muted small d-block">Prix</span>
                            <h4 class="mb-0 text-primary fw-bold" style="font-size: 1.5rem;">
                                {{ number_format($product->price, 2) }} <small class="text-muted" style="font-size: 0.7em;">DT</small>
                            </h4>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary" title="Voir les détails">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($product->stock > 0)
                                <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-sm btn-primary" title="Ajouter au panier">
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
                <i class="bi bi-info-circle"></i> Aucun produit disponible pour le moment.
            </div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $products->links() }}
</div>
@endsection

