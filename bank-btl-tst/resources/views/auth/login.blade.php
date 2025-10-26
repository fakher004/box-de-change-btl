@extends('layouts.app')

@section('title', 'Connexion')
@section('styles')
<style>
    /* Styles pour page de connexion bancaire professionnelle */
/* Styles pour page de connexion bancaire professionnelle */

/* Card de connexion */
.card.shadow.p-4 {
    background: #ffffff;
    border: none;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(2, 63, 45, 0.15);
    padding: 50px 40px !important;
    width: 450px !important;
    max-width: 90vw;
    position: relative;
    overflow: hidden;
}

/* Bande décorative en haut de la card */
.card.shadow.p-4::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #023f2d, #034a35, #023f2d);
}

/* Logo BTL */
.card.shadow.p-4::after {
    content: '';
    position: absolute;
    top: 15px;
    right: 15px;
    width: 60px;
    height: 40px;
    background-image: url("https://btl.tn/wp-content/uploads/2023/06/BTL-logo-color.svg");
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
    opacity: 0.9;
}

/* Titre de connexion */
.card h3.text-center.mb-4 {
    color: #023f2d;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-weight: 700;
    font-size: 32px;
    margin-bottom: 35px !important;
    position: relative;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.card h3.text-center.mb-4::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: linear-gradient(90deg, #023f2d, #034a35);
    border-radius: 2px;
}

/* Styles pour les alertes */
.alert {
    border: none;
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 25px;
    font-weight: 500;
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
}

.alert-danger {
    background: linear-gradient(135deg, rgba(230, 44, 54, 0.1), rgba(230, 44, 54, 0.05));
    color: #e62c36;
    border-left: 4px solid #e62c36;
    font-size: 14px;
}

/* Groupes de champs */
.mb-3 {
    margin-bottom: 25px;
    position: relative;
}

/* Labels */
.form-label {
    color: #023f2d;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 10px;
    display: block;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Champs de saisie */
.form-control {
    width: 100%;
    padding: 18px 20px;
    border: 2px solid rgba(2, 63, 45, 0.2);
    border-radius: 10px;
    font-size: 16px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #ffffff;
    color: #333333;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

.form-control:focus {
    outline: none;
    border-color: #023f2d;
    box-shadow: 0 0 0 4px rgba(2, 63, 45, 0.12);
    background: rgba(2, 63, 45, 0.02);
    transform: translateY(-1px);
}

.form-control:hover {
    border-color: rgba(2, 63, 45, 0.4);
}

.form-control::placeholder {
    color: rgba(51, 51, 51, 0.6);
    font-style: italic;
}

/* Icônes pour les champs */
.mb-3:first-of-type .form-control {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23023f2d' stroke-width='2'%3e%3cpath d='M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2'/%3e%3ccircle cx='12' cy='7' r='4'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 20px;
    padding-right: 50px;
}

.mb-3:last-of-type .form-control {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23023f2d' stroke-width='2'%3e%3crect x='3' y='11' width='18' height='11' rx='2' ry='2'/%3e%3cpath d='m7 11V7a5 5 0 0 1 10 0v4'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 20px;
    padding-right: 50px;
}

/* Bouton de connexion */
.btn-primary.w-100 {
    background: linear-gradient(135deg, #023f2d, #034a35);
    border: none;
    color: #ffffff;
    padding: 18px 35px;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0 5px 20px rgba(2, 63, 45, 0.25);
    position: relative;
    overflow: hidden;
}

.btn-primary.w-100::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    transition: left 0.6s ease;
}

.btn-primary.w-100:hover {
    background: linear-gradient(135deg, #e62c36, #d02532);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(230, 44, 54, 0.35);
}

.btn-primary.w-100:hover::before {
    left: 100%;
}

.btn-primary.w-100:active {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(230, 44, 54, 0.35);
}

/* Animation de chargement pour le bouton */
.btn-primary.w-100:focus {
    outline: none;
    box-shadow: 0 0 0 4px rgba(2, 63, 45, 0.15);
}

/* États de validation */
.form-control.is-valid {
    border-color: #023f2d;
    background-color: rgba(2, 63, 45, 0.02);
}

.form-control.is-invalid {
    border-color: #e62c36;
    background-color: rgba(230, 44, 54, 0.02);
}

/* Responsive design */
@media (max-width: 768px) {
    .card.shadow.p-4 {
        width: 95% !important;
        padding: 40px 30px !important;
        margin: 20px;
    }
    
    .card h3.text-center.mb-4 {
        font-size: 28px;
        margin-bottom: 30px !important;
    }
    
    .form-control {
        padding: 15px 18px;
        font-size: 15px;
    }
    
    .btn-primary.w-100 {
        padding: 15px 25px;
        font-size: 15px;
    }
    
    .mb-3:first-of-type .form-control,
    .mb-3:last-of-type .form-control {
        padding-right: 45px;
        background-size: 18px;
    }
}

@media (max-width: 480px) {
    .container.d-flex.justify-content-center.align-items-center {
        padding: 10px;
    }
    
    .card.shadow.p-4 {
        padding: 30px 25px !important;
    }
    
    .card h3.text-center.mb-4 {
        font-size: 24px;
        letter-spacing: 0.5px;
    }
}

/* Animation d'entrée pour la card */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card.shadow.p-4 {
    animation: slideIn 0.6s ease-out;
}

/* Effet de focus amélioré */
.form-control:focus {
    position: relative;
    z-index: 1;
}

/* Style pour autofocus */
.form-control[autofocus] {
    border-color: rgba(2, 63, 45, 0.3);
    box-shadow: 0 0 0 2px rgba(2, 63, 45, 0.08);
}
</style>
@endsection

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4">Connexion</h3>
      

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">Nom d'utilisateur</label>
                <input value="{{ old('username') }}" type="text" class="form-control" id="username" name="username" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Connexion</button>
        </form>
    </div>
</div>
@endsection
