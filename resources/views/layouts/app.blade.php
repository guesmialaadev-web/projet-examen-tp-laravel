<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AlaaShop') - {{ config('app.name', 'AlaaShop') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-pink: #ff6b9d;
            --light-pink: #ffb3d1;
            --soft-pink: #ffe5f0;
            --dark-pink: #d63384;
            --rose-gold: #e8b4b8;
            --lavender: #e6d5f7;
            --peach: #ffd6cc;
            --shadow-sm: 0 2px 8px rgba(214, 51, 132, 0.1);
            --shadow-md: 0 8px 25px rgba(214, 51, 132, 0.15);
            --shadow-lg: 0 15px 35px rgba(214, 51, 132, 0.25);
            --shadow-xl: 0 20px 50px rgba(214, 51, 132, 0.3);
        }

        * {
            scroll-behavior: smooth;
        }

        body {
            background: linear-gradient(135deg, #ffe5f0 0%, #fff0f5 50%, #ffeef7 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Effet de particules animées en arrière-plan */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(255, 107, 157, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(214, 51, 132, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(255, 179, 209, 0.1) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        main {
            position: relative;
            z-index: 1;
        }

        .navbar {
            background: linear-gradient(135deg, #ff6b9d 0%, #d63384 100%) !important;
            box-shadow: 0 4px 20px rgba(214, 51, 132, 0.4);
            padding: 1rem 0;
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            box-shadow: 0 2px 10px rgba(214, 51, 132, 0.3);
            padding: 0.5rem 0;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            color: white !important;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            letter-spacing: 1px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }

        .navbar-brand i {
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            position: relative;
            padding: 0.5rem 1rem !important;
            border-radius: 20px;
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: white;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .navbar-nav .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.1);
        }

        .navbar-nav .nav-link:hover::before {
            width: 80%;
        }

        .badge {
            padding: 0.5rem 0.8rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .card {
            border: none;
            border-radius: 24px;
            box-shadow: var(--shadow-md);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 107, 157, 0.05) 0%, rgba(214, 51, 132, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 1;
            pointer-events: none;
        }

        .card:hover::before {
            opacity: 1;
        }

        .card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }

        .card-img-top {
            border-radius: 24px 24px 0 0;
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            z-index: 0;
        }

        .card:hover .card-img-top {
            transform: scale(1.08);
        }

        .card-body {
            position: relative;
            z-index: 2;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff6b9d 0%, #d63384 100%);
            border: none;
            border-radius: 30px;
            padding: 0.7rem 2rem;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 15px rgba(214, 51, 132, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #d63384 0%, #ff6b9d 100%);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(214, 51, 132, 0.5);
        }

        .btn-primary:active {
            transform: translateY(-1px) scale(1.02);
        }

        .btn-primary span, .btn-primary i {
            position: relative;
            z-index: 1;
        }

        .btn-outline-primary {
            border: 2px solid var(--primary-pink);
            color: var(--primary-pink);
            border-radius: 25px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--primary-pink);
            color: white;
            transform: translateY(-2px);
        }

        h1, h2, h3, h4, h5 {
            color: #2d1b3d;
            font-weight: 700;
        }

        .text-primary {
            color: var(--primary-pink) !important;
        }

        .badge.bg-primary {
            background: linear-gradient(135deg, #ff6b9d 0%, #d63384 100%) !important;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #51cf66 0%, #40c057 100%) !important;
        }

        footer {
            background: linear-gradient(135deg, #2d1b3d 0%, #1a0f26 100%) !important;
            margin-top: 4rem;
            padding: 2rem 0;
        }

        .page-header {
            background: linear-gradient(135deg, rgba(255, 107, 157, 0.1) 0%, rgba(214, 51, 132, 0.1) 100%);
            padding: 3rem 0;
            border-radius: 20px;
            margin-bottom: 3rem;
            text-align: center;
        }

        .page-header h1 {
            color: var(--primary-pink);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .product-image {
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .alert {
            border-radius: 20px;
            border: none;
            box-shadow: var(--shadow-md);
            backdrop-filter: blur(10px);
            animation: slideInDown 0.5s ease-out;
            border-left: 4px solid;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(212, 237, 218, 0.9) 0%, rgba(195, 230, 203, 0.9) 100%);
            color: #155724;
            border-left-color: #28a745;
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(248, 215, 218, 0.9) 0%, rgba(245, 198, 203, 0.9) 100%);
            color: #721c24;
            border-left-color: #dc3545;
        }

        .alert-info {
            background: linear-gradient(135deg, rgba(209, 236, 241, 0.9) 0%, rgba(190, 227, 235, 0.9) 100%);
            color: #0c5460;
            border-left-color: #17a2b8;
        }

        /* Pagination styles */
        .pagination {
            margin: 0;
            font-size: 0.8rem !important;
        }

        .pagination .page-link {
            color: var(--primary-pink);
            border: 2px solid var(--primary-pink);
            border-radius: 25px;
            padding: 0.3rem 0.6rem;
            margin: 0 0.25rem;
            font-size: 0.8rem !important;
            line-height: 1.2 !important;
            transition: all 0.3s ease;
        }

        /* Exclure first-child et last-child du style général */
        .pagination .page-item:not(:first-child):not(:last-child) .page-link {
            font-size: 0.8rem !important;
        }

        .pagination .page-link:hover {
            background: var(--primary-pink);
            color: white;
            transform: translateY(-2px);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #ff6b9d 0%, #d63384 100%);
            border-color: var(--primary-pink);
            color: white;
        }

        .pagination .page-item.disabled .page-link {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination .page-link i,
        .pagination .page-link svg {
            font-size: 0.7rem !important;
            width: 0.7rem !important;
            height: 0.7rem !important;
        }

        /* Exclure first-child et last-child des icônes générales */
        .pagination .page-item:not(:first-child):not(:last-child) .page-link i,
        .pagination .page-item:not(:first-child):not(:last-child) .page-link svg {
            font-size: 0.7rem !important;
        }

        /* Réduire la taille des icônes de flèches dans les boutons */
        .btn i.bi-arrow-left,
        .btn i.bi-arrow-right,
        .btn i.bi-arrow-right-circle {
            font-size: 0.9rem !important;
        }

        /* S'assurer que les icônes ne sont pas trop grandes */
        .btn i {
            font-size: inherit;
        }

        .btn-sm i {
            font-size: 0.875rem;
        }

        /* Style spécifique pour les boutons Previous et Next - TAILLE TRÈS RÉDUITE - SPÉCIFICITÉ MAXIMALE */
        ul.pagination li.page-item:first-child a.page-link,
        ul.pagination li.page-item:last-child a.page-link,
        .pagination > .page-item:first-child > .page-link,
        .pagination > .page-item:last-child > .page-link {
            font-size: 0.10rem !important;
            padding: 0.15rem 0.3rem !important;
            min-width: auto !important;
            line-height: 1.1 !important;
            height: auto !important;
            max-height: 26px !important;
        }

        /* Réduire les flèches Previous et Next */
        ul.pagination li.page-item:first-child a.page-link[rel="prev"],
        ul.pagination li.page-item:last-child a.page-link[rel="next"],
        .pagination .page-link[rel="prev"],
        .pagination .page-link[rel="next"] {
            font-size: 0.10rem !important;
            padding: 0.12rem 0.25rem !important;
        }

        /* Cibler spécifiquement les boutons Previous et Next désactivés */
        ul.pagination li.page-item.disabled:first-child a.page-link,
        ul.pagination li.page-item.disabled:last-child a.page-link,
        .pagination .page-item.disabled:first-child .page-link,
        .pagination .page-item.disabled:last-child .page-link {
            font-size: 0.10rem !important;
            padding: 0.12rem 0.25rem !important;
        }

        /* Réduire la taille des icônes dans Previous et Next - SPÉCIFICITÉ MAXIMALE */
        ul.pagination li.page-item:first-child a.page-link i,
        ul.pagination li.page-item:first-child a.page-link svg,
        ul.pagination li.page-item:last-child a.page-link i,
        ul.pagination li.page-item:last-child a.page-link svg,
        .pagination > .page-item:first-child > .page-link > i,
        .pagination > .page-item:first-child > .page-link > svg,
        .pagination > .page-item:last-child > .page-link > i,
        .pagination > .page-item:last-child > .page-link > svg {
            font-size: 0.10rem !important;
            width: 0.10rem !important;
            height: 0.10rem !important;
            max-width: 0.10rem !important;
            max-height: 0.10rem !important;
        }

        /* Réduire la taille du texte dans Previous et Next */
        ul.pagination li.page-item:first-child a.page-link span,
        ul.pagination li.page-item:last-child a.page-link span,
        .pagination > .page-item:first-child > .page-link > span,
        .pagination > .page-item:last-child > .page-link > span {
            font-size: 0.10rem !important;
        }

        /* Taille pour TOUT le contenu des liens Previous/Next */
        ul.pagination li.page-item:first-child a.page-link *,
        ul.pagination li.page-item:last-child a.page-link *,
        .pagination > .page-item:first-child > .page-link *,
        .pagination > .page-item:last-child > .page-link * {
            font-size: 0.10rem !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-flower1"></i> AlaaShop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border-color: white;">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                {{-- Menu gauche --}}
                <ul class="navbar-nav me-auto">
                    @auth
                        @if(Auth::user()->is_admin)
                            {{-- Menu spécial ADMIN --}}
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-shield-lock"></i> Admin
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.products.index') }}">
                                    <i class="bi bi-bag-heart"></i> Produits (admin)
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.categories.index') }}">
                                    <i class="bi bi-tags"></i> Catégories (admin)
                                </a>
                            </li>
                        @else
                            {{-- Menu CLIENT normal --}}
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('products.index') }}">
                                    <i class="bi bi-bag-heart"></i> Produits
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('categories.index') }}">
                                    <i class="bi bi-grid"></i> Catégories
                                </a>
                            </li>
                        @endif
                    @else
                        {{-- Visiteur non connecté : menu client --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('products.index') }}">
                                <i class="bi bi-bag-heart"></i> Produits
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('categories.index') }}">
                                <i class="bi bi-grid"></i> Catégories
                            </a>
                        </li>
                    @endauth
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3"></i> Panier
                            @php
                                $cartCount = array_sum(session('cart', []));
                            @endphp
                            @if($cartCount > 0)
                                <span class="badge bg-light text-dark" id="cart-count">{{ $cartCount }}</span>
                            @else
                                <span class="badge bg-light text-dark" id="cart-count" style="display: none;">0</span>
                            @endif
                        </a>
                    </li>
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-bag-check"></i> Mes Commandes</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                                        @csrf
                                        <button type="submit" class="dropdown-item w-100">
                                            <i class="bi bi-box-arrow-right"></i> Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Connexion
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="bi bi-person-plus"></i> Inscription
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        @yield('content')
    </main>

    <footer class="footer text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">
                <i class="bi bi-heart-fill text-danger"></i>
                &copy; {{ date('Y') }} AlaaShop - Votre beauté, notre passion
                <i class="bi bi-heart-fill text-danger"></i>
            </p>
        </div>
    </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script>
            // Animation de la navbar au scroll
            $(window).scroll(function() {
                if ($(this).scrollTop() > 50) {
                    $('.navbar').addClass('scrolled');
                } else {
                    $('.navbar').removeClass('scrolled');
                }
            });

            // Animation d'apparition des cartes
            $(document).ready(function() {
                $('.card').each(function(index) {
                    $(this).css({
                        'opacity': '0',
                        'transform': 'translateY(30px)'
                    });
                    setTimeout(() => {
                        $(this).animate({
                            'opacity': '1',
                            'transform': 'translateY(0)'
                        }, 600, 'swing');
                    }, index * 100);
                });
            });

            // Animation des boutons
            $('.btn-primary, .btn-outline-primary').on('mouseenter', function() {
                $(this).addClass('animate__animated animate__pulse');
            }).on('mouseleave', function() {
                $(this).removeClass('animate__animated animate__pulse');
            });
        </script>
        <script>
        // Fonction pour mettre à jour le compteur du panier
        function updateCartCount() {
            $.ajax({
                url: '{{ route("cart.count") }}',
                method: 'GET',
                success: function(response) {
                    var count = response.count || 0;
                    $('#cart-count').text(count);
                    if (count > 0) {
                        $('#cart-count').show();
                    } else {
                        $('#cart-count').hide();
                    }
                },
                error: function() {
                    // En cas d'erreur, calculer depuis la session côté serveur
                    var cartCount = {{ count(session('cart', [])) }};
                    $('#cart-count').text(cartCount);
                    if (cartCount > 0) {
                        $('#cart-count').show();
                    } else {
                        $('#cart-count').hide();
                    }
                }
            });
        }

        // Mettre à jour le compteur au chargement de la page
        $(document).ready(function() {
            updateCartCount();
            // Mettre à jour aussi après un court délai pour s'assurer que la session est à jour
            setTimeout(updateCartCount, 500);
        });
    </script>
    @yield('scripts')
</body>
</html>

