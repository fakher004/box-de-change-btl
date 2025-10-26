@extends('layouts.app')

@section('title', 'Ajouter un utilisateur')

@section('styles')
<style>

/* Styles pour formulaire bancaire professionnel */

.col-md-6.mx-auto {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(2, 63, 45, 0.1);
    padding: 40px;
    margin-top: 40px;
    margin-bottom: 40px;
    border: 1px solid rgba(2, 63, 45, 0.08);
    max-width: 500px;
}

.col-md-6.mx-auto h2 {
    color: #023f2d;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-weight: 600;
    font-size: 28px;
    margin-bottom: 30px;
    text-align: center;
    position: relative;
    padding-bottom: 15px;
}

.col-md-6.mx-auto h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #023f2d, #034a35);
    border-radius: 2px;
}

/* Styles pour les alertes */
.alert {
    border: none;
    border-radius: 8px;
    padding: 15px 20px;
    margin-bottom: 25px;
    font-weight: 500;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.alert-success {
    background: linear-gradient(135deg, rgba(2, 63, 45, 0.1), rgba(2, 63, 45, 0.05));
    color: #023f2d;
    border-left: 4px solid #023f2d;
}

.alert-danger {
    background: linear-gradient(135deg, rgba(230, 44, 54, 0.1), rgba(230, 44, 54, 0.05));
    color: #e62c36;
    border-left: 4px solid #e62c36;
}

.alert ul {
    margin: 0;
    padding-left: 20px;
}

.alert li {
    margin-bottom: 5px;
}

.alert li:last-child {
    margin-bottom: 0;
}

/* Styles pour le formulaire */
.col-md-6.mx-auto form {
    margin-top: 30px;
}

.mb-3 {
    margin-bottom: 25px;
    position: relative;
}

.form-label {
    color: #023f2d;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 8px;
    display: block;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.form-control {
    width: 100%;
    padding: 15px 18px;
    border: 2px solid rgba(2, 63, 45, 0.2);
    border-radius: 8px;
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
    box-shadow: 0 0 0 3px rgba(2, 63, 45, 0.1);
    background: rgba(2, 63, 45, 0.02);
}

.form-control:hover {
    border-color: rgba(2, 63, 45, 0.4);
}

.form-control::placeholder {
    color: rgba(51, 51, 51, 0.6);
    font-style: italic;
}

/* Style pour le bouton */
.btn-primary {
    background: linear-gradient(135deg, #023f2d, #034a35);
    border: none;
    color: #ffffff;
    padding: 15px 35px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
    margin-top: 15px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0 4px 15px rgba(2, 63, 45, 0.2);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #e62c36, #d02532);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(230, 44, 54, 0.3);
}

.btn-primary:active {
    transform: translateY(0);
    box-shadow: 0 2px 10px rgba(230, 44, 54, 0.3);
}

/* Animation pour les champs de formulaire */
.form-control:focus + .form-label,
.form-control:not(:placeholder-shown) + .form-label {
    color: #023f2d;
}

/* Responsive design */
@media (max-width: 768px) {
    .col-md-6.mx-auto {
        margin: 20px 15px;
        padding: 30px 25px;
    }
    
    .col-md-6.mx-auto h2 {
        font-size: 24px;
        margin-bottom: 25px;
    }
    
    .form-control {
        padding: 12px 15px;
        font-size: 15px;
    }
    
    .btn-primary {
        padding: 12px 25px;
        font-size: 15px;
    }
}

/* Effet de validation visuelle */
.form-control.is-valid {
    border-color: #023f2d;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23023f2d' d='m2.3 6.73.29-.29L5.25 3.8l-.29-.29L3.2 5.27 2.04 4.11l-.29.29z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 16px;
}

.form-control.is-invalid {
    border-color: #e62c36;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23e62c36'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.25 5.25 1.5 1.5m0-1.5-1.5 1.5'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 16px;
}

/* Ajout d'une icône subtile pour le secteur bancaire */
.col-md-6.mx-auto::before {
    content: '';
    position: absolute;
    top: -1px;
    left: -1px;
    right: -1px;
    height: 4px;
    background: linear-gradient(90deg, #023f2d, #034a35, #023f2d);
    border-radius: 12px 12px 0 0;
}

/* Amélioration de l'accessibilité */
.form-control:focus {
    z-index: 2;
    position: relative;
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

/* Style pour les messages d'erreur individuels */
.invalid-feedback {
    display: block;
    color: #e62c36;
    font-size: 13px;
    margin-top: 5px;
    font-weight: 500;
}

</style>
@endsectionz
@section('content')
<div class="col-md-6 mx-auto">
  
    <h2>Ajouter un nouvel utilisateur</h2>
    <div class="card shadow p-4" style="width: 400px;"> 
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="mb-3">
            <label for="username" class="form-label">Nom d'utilisateur</label>
            <input type="text" name="username" id="username" class="form-control" required value="{{ old('username') }}">

        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Créer l'utilisateur</button>
    </form>
</div>
@endsection
