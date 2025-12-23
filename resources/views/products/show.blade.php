@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="page-header mb-4">
    <h1><i class="bi bi-sparkles"></i> Détails du Produit</h1>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-lg" style="overflow: hidden; border-radius: 30px;">
            @if($product->image)
                <img src="{{ $product->image_url ?? $product->image }}" class="img-fluid product-image" alt="{{ $product->name }}" style="max-height: 600px; width: 100%; object-fit: cover; transition: transform 0.5s ease;">
            @else
                <div class="d-flex align-items-center justify-content-center" style="height: 500px; background: linear-gradient(135deg, #ffe5f0 0%, #ffb3d1 100%);">
                    <i class="bi bi-image text-white" style="font-size: 6rem; opacity: 0.5;"></i>
                </div>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
            <div class="card-body p-5">
                <div class="mb-3">
                    <span class="badge bg-primary mb-2">{{ $product->category->name }}</span>
                    @if($product->stock > 0)
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i> En stock ({{ $product->stock }} disponibles)
                        </span>
                    @else
                        <span class="badge bg-danger">
                            <i class="bi bi-x-circle"></i> Rupture de stock
                        </span>
                    @endif
                </div>

                <h1 class="mb-3 fw-bold" style="font-size: 2.5rem; background: linear-gradient(135deg, #d63384 0%, #ff6b9d 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    {{ $product->name }}
                </h1>

                <div class="mb-4">
                    <span class="text-muted small d-block mb-1">Prix</span>
                    <h2 class="text-primary mb-0 fw-bold" style="font-size: 2.5rem;">
                        {{ number_format($product->price, 2) }} <small class="text-muted" style="font-size: 0.5em;">DT</small>
                    </h2>
                </div>

                <hr class="my-4" style="border-top: 2px solid rgba(214, 51, 132, 0.2);">

                <h5 class="mb-3 fw-bold">
                    <i class="bi bi-info-circle text-primary"></i> Description
                </h5>
                <p class="text-muted mb-4" style="line-height: 2; font-size: 1.1rem;">{{ $product->description }}</p>

                @if($product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-123"></i> Quantité
                            </label>
                            <div class="input-group" style="max-width: 250px;">
                                <button type="button" class="btn btn-outline-secondary" onclick="decreaseQuantity()">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control text-center fw-bold" style="border-left: none; border-right: none;">
                                <button type="button" class="btn btn-outline-secondary" onclick="increaseQuantity()">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                            <small class="text-muted">Maximum: {{ $product->stock }} unités</small>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-cart-plus"></i> Ajouter au panier
                        </button>
                    </form>
                @endif

                <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-arrow-left"></i> Retour aux produits
                </a>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    function increaseQuantity() {
        const input = document.getElementById('quantity');
        const max = parseInt(input.getAttribute('max'));
        const current = parseInt(input.value);
        if (current < max) {
            input.value = current + 1;
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('quantity');
        const current = parseInt(input.value);
        if (current > 1) {
            input.value = current - 1;
        }
    }

    // Animation de l'image au survol
    $(document).ready(function() {
        $('.product-image').hover(
            function() {
                $(this).css('transform', 'scale(1.05)');
            },
            function() {
                $(this).css('transform', 'scale(1)');
            }
        );
    });
</script>
@endsection

