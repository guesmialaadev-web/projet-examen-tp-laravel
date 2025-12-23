@extends('layouts.app')

@section('title', 'Commande #' . $order->id)

@section('content')
<div class="page-header">
    <h1><i class="bi bi-receipt"></i> Commande #{{ $order->id }}</h1>
    <p class="text-muted">
        <i class="bi bi-calendar"></i> Date: {{ $order->created_at->format('d/m/Y à H:i') }}
        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }} ms-2">
            {{ ucfirst($order->status) }}
        </span>
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header" style="background: linear-gradient(135deg, rgba(255, 107, 157, 0.1) 0%, rgba(214, 51, 132, 0.1) 100%);">
                <h5 class="mb-0"><i class="bi bi-bag-heart"></i> Articles commandés</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                            <tr>
                                <td><strong>{{ $item->product->name }}</strong></td>
                                <td>{{ number_format($item->price, 2) }} DT</td>
                                <td><span class="badge bg-primary">{{ $item->quantity }}</span></td>
                                <td class="fw-bold text-primary">{{ number_format($item->price * $item->quantity, 2) }} DT</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-active">
                            <th colspan="3" class="text-end">Total:</th>
                            <th class="text-primary fs-4">{{ number_format($order->total, 2) }} DT</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm" style="background: rgba(255, 255, 255, 0.95);">
            <div class="card-header" style="background: linear-gradient(135deg, rgba(255, 107, 157, 0.1) 0%, rgba(214, 51, 132, 0.1) 100%);">
                <h5 class="mb-0"><i class="bi bi-truck"></i> Informations de livraison</h5>
            </div>
            <div class="card-body">
                <p class="mb-3">
                    <i class="bi bi-envelope text-primary"></i>
                    <strong>Email:</strong><br>
                    {{ $order->email }}
                </p>
                <p class="mb-3">
                    <i class="bi bi-telephone text-primary"></i>
                    <strong>Téléphone:</strong><br>
                    {{ $order->phone }}
                </p>
                <p class="mb-0">
                    <i class="bi bi-geo-alt text-primary"></i>
                    <strong>Adresse:</strong><br>
                    {{ $order->shipping_address }}
                </p>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Retour à mes commandes
    </a>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-bag-heart"></i> Continuer mes achats
    </a>
</div>
@endsection

