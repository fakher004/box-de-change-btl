<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BTL Change')</title>
    <!-- Liens vers les feuilles de style Bootstrap et Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Styles CSS personnalisés -->
    <link rel="stylesheet" href="{{ asset('css/bank-style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/btl-style.css') }}">
    @yield('styles')

</head>

<body>



    <!-- Conteneur principal de l'application -->
    <div class="app-container">
        <!-- Barre de navigation (Navbar) -->
    <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="https://btl.tn/wp-content/uploads/2023/06/BTL-logo-color.svg">
        </a>

        <!-- Bouton responsive -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Liens de navigation -->
        @php
            $hideRoutes = ['login', 'register', 'password.request', 'password.reset', 'password.confirm', 'verification.notice'];
        @endphp

        @if (!in_array(Route::currentRouteName(), $hideRoutes))
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
    @auth
        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('achat.form') ? 'active' : '' }}" href="{{ route('achat.form') }}">Achat</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('vente.form') ? 'active' : '' }}" href="{{ route('vente.form') }}">Vente</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('transactions.list') ? 'active' : '' }}" href="{{ route('transactions.list') }}">Transactions</a>
        </li>
        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="nav-link btn btn-link" type="submit">Se déconnecter</button>
            </form>
        </li>
       
    

    @endauth

    @guest
        {{-- Optionnel : lien vers login si besoin --}}
        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Connexion</a>
        </li>
    @endguest
</ul>
            </div>
        @endif
    </div>
</nav>


        <!-- Contenu principal de la page -->
        <main class="container-fluid my-4 flex-grow-1">

            <!-- Affichage des messages de session (succès ou erreur) -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content') <!-- Ici sera injecté le contenu spécifique de chaque page -->
         
        </main>

        <!-- Pied de page (Footer) -->
        <footer class="footer">
            <div class="container">
                <p>&copy; {{ date('Y') }} BTL Change. Tous droits réservés.</p>
                <p>
                    <a href="#">Politique de Confidentialité</a> | 
                    <a href="#">Conditions d'Utilisation</a>
                </p>
            </div>
        </footer>
    </div>

    <!-- Scripts JavaScript de Bootstrap et personnalisés -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/bank-script.js') }}"></script>
    <script src="{{ asset('js/btl-script.js') }}"></script>
    @yield('scripts') <!-- Ici seront injectés les scripts spécifiques à chaque page -->
</body>
</html> 