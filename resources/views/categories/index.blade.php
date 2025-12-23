@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-grid-3x3-gap"></i> Nos Catégories Beauté</h1>
    <p class="text-muted">Explorez notre gamme complète de produits cosmétiques</p>
</div>

<div class="row">
    @forelse($categories as $category)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-flower1" style="font-size: 3rem; color: var(--primary-pink);"></i>
                    </div>
                    <h4 class="card-title fw-bold">{{ $category->name }}</h4>
                    <p class="card-text text-muted">{{ Str::limit($category->description, 100) }}</p>
                    <p class="text-primary fw-bold mb-3">
                        <i class="bi bi-bag-heart"></i> {{ $category->products->count() }} produit(s)
                    </p>
                    <a href="{{ route('categories.show', $category) }}" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle"></i> Découvrir
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Aucune catégorie disponible pour le moment.
            </div>
        </div>
    @endforelse
</div>
@endsection

