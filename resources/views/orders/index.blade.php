@extends('layouts.app')

@section('title', 'Mes Commandes')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-bag-check"></i> Mes Commandes</h1>
    <p class="text-muted">Historique de toutes vos commandes</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($orders->count() > 0)
    <div class="row">
        @foreach($orders as $order)
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header" style="background: linear-gradient(135deg, rgba(255, 107, 157, 0.1) 0%, rgba(214, 51, 132, 0.1) 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="bi bi-receipt"></i> Commande #{{ $order->id }}
                            </h5>
                            <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-2">
                            <i class="bi bi-calendar"></i> {{ $order->created_at->format('d/m/Y H:i') }}
                        </p>
                        <p class="mb-2">
                            <strong>Total:</strong>
                            <span class="text-primary fw-bold fs-5">{{ number_format($order->total, 2) }} DT</span>
                        </p>
                        <p class="mb-2">
                            <strong>Articles:</strong> {{ $order->orderItems->sum('quantity') }} produit(s)
                        </p>
                        <p class="mb-3">
                            <strong>Adresse:</strong> {{ Str::limit($order->shipping_address, 50) }}
                        </p>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary w-100">
                            <i class="bi bi-eye"></i> Voir les détails
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="alert alert-info text-center py-5">
        <i class="bi bi-bag-x" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
        <h4>Vous n'avez pas encore de commandes</h4>
        <p class="mb-3">Commencez à faire vos achats dès maintenant !</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary">
            <i class="bi bi-bag-heart"></i> Parcourir les produits
        </a>
    </div>
@endif
@endsection

