@extends('layouts.app')

@section('title', 'Panier')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-cart3"></i> Mon Panier</h1>
    <p class="text-muted">Vos articles sélectionnés</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(count($products) > 0)
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item['product']->image)
                                                <img src="{{ $item['product']->image_url ?? $item['product']->image }}" alt="{{ $item['product']->name }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                            @endif
                                            <strong>{{ $item['product']->name }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ number_format($item['product']->price, 2) }} DT</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $item['quantity'] }}</span>
                                    </td>
                                    <td class="fw-bold text-primary">{{ number_format($item['subtotal'], 2) }} DT</td>
                                    <td>
                                        <form action="{{ route('cart.remove') }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <form action="{{ route('cart.clear') }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-x-circle"></i> Vider le panier
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, rgba(255, 107, 157, 0.1) 0%, rgba(214, 51, 132, 0.1) 100%);">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">
                        <i class="bi bi-receipt"></i> Résumé de commande
                    </h5>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fs-5">Total:</span>
                        <strong class="fs-4 text-primary">{{ number_format($total, 2) }} DT</strong>
                    </div>
                    @auth
                        <a href="{{ route('orders.create') }}" class="btn btn-primary w-100 btn-lg">
                            <i class="bi bi-bag-check"></i> Passer la commande
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary w-100 btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter pour commander
                        </a>
                        <p class="text-center mt-2 small text-muted">
                            Pas encore de compte ? <a href="{{ route('register') }}" style="color: var(--primary-pink);">Inscrivez-vous</a>
                        </p>
                    @endauth
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100 mt-2">
                        <i class="bi bi-arrow-left"></i> Continuer mes achats
                    </a>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-info text-center py-5">
        <i class="bi bi-cart-x" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
        <h4>Votre panier est vide</h4>
        <p class="mb-3">Découvrez nos produits beauté et ajoutez-les à votre panier !</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary">
            <i class="bi bi-bag-heart"></i> Parcourir les produits
        </a>
    </div>
@endif
@endsection

