@extends('layouts.app')

@section('content')
<style>
/* Design professionnel banque BTL - Couleurs principales : vert foncé #023f2d et rouge #e62c36 */

/* TABLEAU DESIGN */
.table {
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(2, 63, 45, 0.15);
    border: 2px solid #023f2d;
    background: #ffffff;
    margin: 0;
    animation: tablePulse 1s ease-in-out;
}

@keyframes tablePulse {
    0% { box-shadow: 0 12px 40px rgba(2, 63, 45, 0.15); }
    50% { box-shadow: 0 15px 50px rgba(2, 63, 45, 0.25); }
    100% { box-shadow: 0 12px 40px rgba(2, 63, 45, 0.15); }
}

.table thead {
    background: #023f2d;
    position: relative;
}

.table thead::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #023f2d, #e62c36, #023f2d);
}

.table th {
    background: #023f2d;
    color: #ffffff;
    font-weight: 700;
    padding: 22px 30px;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    font-size: 14px;
    border: none;
    text-align: left;
    position: relative;
}

.table th:first-child { padding-left: 35px; }
.table th:last-child { padding-right: 35px; }

.table th::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 10px;
    transform: translateY(-50%);
    width: 4px;
    height: 20px;
    background: #ffffff;
    border-radius: 2px;
}

.table td {
    padding: 25px 30px;
    border: none;
    border-bottom: 2px solid #f8f9fa;
    color: #2c3e50;
    vertical-align: middle;
    font-weight: 500;
    font-size: 16px;
    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    background: #ffffff;
}

.table td:first-child { padding-left: 35px; border-left: 4px solid transparent; }
.table td:last-child { padding-right: 35px; }

.table tbody tr {
    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    position: relative;
    cursor: pointer;
    animation: professionalFadeIn 0.6s ease forwards;
    opacity: 0;
}

.table tbody tr:nth-child(1) { animation-delay: 0.1s; }
.table tbody tr:nth-child(2) { animation-delay: 0.2s; }
.table tbody tr:nth-child(3) { animation-delay: 0.3s; }
.table tbody tr:nth-child(4) { animation-delay: 0.4s; }
.table tbody tr:nth-child(5) { animation-delay: 0.5s; }

@keyframes professionalFadeIn {
    0% { opacity: 0; transform: translateY(20px) scale(0.95); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
}

.table tbody tr:hover {
    background: linear-gradient(90deg, rgba(230, 44, 54, 0.08), rgba(230, 44, 54, 0.03));
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(230, 44, 54, 0.2);
}

.table tbody tr:hover td:first-child { border-left-color: #e62c36; }
.table tbody tr:hover td { background: transparent; color: #1a252f; }

.table tbody tr:last-child td { border-bottom: none; }

.table tbody tr td:first-child {
    font-weight: 800;
    color: #023f2d;
    font-size: 18px;
    position: relative;
}
.table tbody tr td:first-child::after {
    content: '';
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    width: 2px;
    height: 25px;
    background: #023f2d;
    opacity: 0.3;
}

.table tbody tr td:nth-child(2) {
    font-weight: 600;
    color: #34495e;
    font-size: 16px;
    position: relative;
}
.table tbody tr:hover td:nth-child(2) {
    color: #e62c36;
    font-weight: 700;
}

/* Style pour message vide */
.table tbody tr td[colspan="3"] {
    text-align: center;
    padding: 60px 30px;
    color: #7f8c8d;
    font-size: 18px;
    font-weight: 500;
    background: linear-gradient(135deg, #f8f9fa, #ffffff);
    position: relative;
}
.table tbody tr td[colspan="3"]::before {
    content: '⚠';
    display: block;
    font-size: 48px;
    color: #023f2d;
    margin-bottom: 15px;
    opacity: 0.7;
}

/* SUPPRESSION des bordures Bootstrap */
.table-bordered,
.table-bordered th,
.table-bordered td,
.table-bordered thead th,
.table-bordered tbody + tbody {
    border: none !important;
}

/* FORMULAIRES */
.table form {
    margin: 0;
    display: inline-block;
}
.table form button {
    cursor: pointer;
    user-select: none;
}

/* BOUTONS GLOBALS */
.btn-sm {
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
}

.btn-primary,
.btn-danger {
    background: #023f2d;
    color: #ffffff;
    border-color: #023f2d;
    box-shadow: 0 6px 20px rgba(2, 63, 45, 0.3);
    position: relative;
    overflow: hidden;
}

.btn-primary span,
.btn-danger span {
    position: relative;
    z-index: 1;
}

.btn-primary::before,
.btn-danger::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: #e62c36;
    transition: left 0.3s ease;
    z-index: 0;
}

.btn-primary:hover,
.btn-danger:hover {
    color: #ffffff;
    border-color: #e62c36;
    transform: translateY(-3px);
}

.btn-primary:hover::before,
.btn-danger:hover::before {
    left: 0;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .table th, .table td { padding: 18px 25px; font-size: 15px; }
    .table th:first-child, .table td:first-child { padding-left: 25px; }
    .table th:last-child, .table td:last-child { padding-right: 25px; }
    .btn-sm { padding: 10px 18px; font-size: 12px; }
    .table tbody tr:hover { transform: none; box-shadow: 0 4px 15px rgba(230, 44, 54, 0.15); }
}
@media (max-width: 576px) {
    .table { border-radius: 10px; }
    .table th, .table td { padding: 15px 20px; font-size: 14px; }
    .table tbody tr td:first-child { font-size: 16px; }
}
</style>

<div class="container mt-4">
    <h2>Liste des utilisateurs</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3"> <span>Ajouter un utilisateur</span></a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom d'utilisateur</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->username }}</td>
                    <td>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                              onsubmit="return confirm('Confirmer la suppression ?')">
                            @csrf
                            @method('DELETE')
                           <button class="btn btn-sm btn-danger"><span>Supprimer</span></button>

                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Aucun utilisateur trouvé.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
