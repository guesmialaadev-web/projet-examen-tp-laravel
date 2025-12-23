@extends('layouts.app')

@section('title', 'Passer une commande')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-bag-check"></i> Passer une commande</h1>
    <p class="text-muted">Finalisez votre commande en quelques étapes</p>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show">
        <i class="bi bi-info-circle-fill"></i> {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header" style="background: linear-gradient(135deg, rgba(255, 107, 157, 0.1) 0%, rgba(214, 51, 132, 0.1) 100%);">
                <h5 class="mb-0"><i class="bi bi-receipt"></i> Récapitulatif de votre commande</h5>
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
                        @foreach($products as $item)
                            <tr>
                                <td><strong>{{ $item['product']->name }}</strong></td>
                                <td>{{ number_format($item['product']->price, 2) }} DT</td>
                                <td><span class="badge bg-primary">{{ $item['quantity'] }}</span></td>
                                <td class="fw-bold text-primary">{{ number_format($item['subtotal'], 2) }} DT</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-active">
                            <th colspan="3" class="text-end">Total:</th>
                            <th class="text-primary fs-5">{{ number_format($total, 2) }} DT</th>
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
            <div class="card-body p-4">
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> Email
                        </label>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email', auth()->user()->email ?? '') }}"
                               {{ auth()->check() ? 'readonly' : '' }}
                               style="border-radius: 15px; border: 2px solid #e0e0e0;">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if(auth()->check())
                            <small class="form-text text-muted"><i class="bi bi-info-circle"></i> Email de votre compte</small>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">
                            <i class="bi bi-telephone"></i> Téléphone
                        </label>
                        <input type="text"
                               class="form-control @error('phone') is-invalid @enderror"
                               id="phone"
                               name="phone"
                               value="{{ old('phone') }}"
                               required
                               style="border-radius: 15px; border: 2px solid #e0e0e0;">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="shipping_address" class="form-label">
                            <i class="bi bi-geo-alt"></i> Adresse de livraison
                        </label>
                        <textarea class="form-control @error('shipping_address') is-invalid @enderror"
                                  id="shipping_address"
                                  name="shipping_address"
                                  rows="3"
                                  required
                                  style="border-radius: 15px; border: 2px solid #e0e0e0;">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        <i class="bi bi-check-circle"></i> Confirmer la commande
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

