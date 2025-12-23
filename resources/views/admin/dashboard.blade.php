@extends('layouts.app')

@section('title', 'Espace Admin - AlaaShop')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card glass-card shadow-soft border-0">
                <div class="card-body text-center py-5">
                    <h1 class="card-title mb-3">
                        <i class="bi bi-shield-lock-fill text-danger"></i>
                        Espace Admin
                    </h1>
                    <p class="text-muted mb-4">
                        Bienvenue dans l’espace d’administration d’<strong>AlaaShop</strong>.<br>
                        Ici, tu peux gérer les <strong>produits</strong> et les <strong>catégories</strong> de ta boutique.
                    </p>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-bag-heart-fill me-2"></i>
                                Gérer les produits
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary btn-lg w-100">
                                <i class="bi bi-tags-fill me-2"></i>
                                Gérer les catégories
                            </a>
                        </div>
                    </div>

                    <hr class="my-4">

                    <a href="{{ route('home') }}" class="btn btn-link text-muted">
                        <i class="bi bi-arrow-left-circle me-1"></i>
                        Retour au site
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection


