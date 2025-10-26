@extends('layouts.app')

@section('title', 'Liste des Transactions - BTL Change')

@section('styles')
<link href="{{ asset('css/list.css') }}" rel="stylesheet">
<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
.filters-section .card {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.filters-section .form-control-sm {
    border-radius: 0.375rem;
}
.table th {
    font-weight: 600;
    font-size: 0.875rem;
}
.alert {
    border: none;
    border-radius: 0.5rem;
}
</style>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="display-5 text-primary mb-1">
                    <i class="fas fa-list-alt me-2"></i>
                    Liste des Transactions
                </h1>
                <p class="text-muted mb-0">Historique complet des opérations de change</p>
            </div>
            <div class="text-end">
                <a href="{{ route('achat.form') }}" class="btn btn-primary me-2">
                    <i class="fas fa-plus me-1"></i> Nouvel Achat
                </a>
                <a href="{{ route('vente.form') }}" class="btn btn-success">
                    <i class="fas fa-plus me-1"></i> Nouvelle Vente
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card form-card border-0">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-history me-2"></i>
                    Toutes les Transactions
                </h4>
            </div>
            <div class="card-body">
                @if(($achats && $achats->count() > 0) || ($ventes && $ventes->count() > 0))
                    
                    <!-- Zone de filtres simplifiée -->
                    <div class="filters-section mb-4">
                        <div class="card bg-light border-0">
                            <div class="card-body py-3">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-3">
                                        <label for="dateFrom" class="form-label small text-muted">Date de début</label>
                                        <input type="date" class="form-control form-control-sm" id="dateFrom" name="dateFrom">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="dateTo" class="form-label small text-muted">Date de fin</label>
                                        <input type="date" class="form-control form-control-sm" id="dateTo" name="dateTo">
                                    </div>
                                  
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" id="clearFilters">
                                            <i class="fas fa-times me-1"></i>Effacer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-tabs mb-4" id="transactionTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="achats-tab" data-bs-toggle="tab" data-bs-target="#achats" type="button" role="tab" aria-controls="achats" aria-selected="true">
                                Achats ({{ $achats->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="ventes-tab" data-bs-toggle="tab" data-bs-target="#ventes" type="button" role="tab" aria-controls="ventes" aria-selected="false">
                                Ventes ({{ $ventes->count() }})
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="transactionTabsContent">
                        <!-- Tab Achats -->
                        <div class="tab-pane fade show active" id="achats" role="tabpanel" aria-labelledby="achats-tab">
                            @if($achats && $achats->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped" id="achatsTable">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>ID</th>
                                                <th>Date</th>
                                                <th>Bénéficiaire</th>
                                                <th>Devise</th>
                                                <th>Montant Devise</th>
                                                <th>Montant TND</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($achats as $achat)
                                            <tr>
                                                <td>{{ $achat->id }}</td>
                                                <td data-order="{{ $achat->created_at->format('Y-m-d H:i:s') }}">{{ $achat->created_at->format('d/m/Y H:i') }}</td>
                                                <td>{{ $achat->NomBeneficiare }} {{ $achat->Prenomeneficiare }}</td>
                                                <td>{{ $achat->devise }}</td>
                                                <td data-order="{{ $achat->montantDevise }}">{{ number_format($achat->montantDevise, 2) }}</td>
                                                <td data-order="{{ $achat->montantTnd }}">{{ number_format($achat->montantTnd, 3) }}</td>
                                                <td>
                                                    <a href="{{ route('transactions.pdf', ['type' => 'achat', 'id' => $achat->id]) }}" 
                                                       class="btn btn-sm btn-outline-primary" title="Télécharger PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info text-center" role="alert">
                                    Aucune transaction d'achat enregistrée.
                                </div>
                            @endif
                        </div>

                        <!-- Tab Ventes -->
                        <div class="tab-pane fade" id="ventes" role="tabpanel" aria-labelledby="ventes-tab">
                            @if($ventes && $ventes->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped" id="ventesTable">
                                        <thead class="table-success">
                                            <tr>
                                                <th>ID</th>
                                                <th>Date</th>
                                                <th>Client</th>
                                                <th>Devise</th>
                                                <th>Montant Devise</th>
                                                <th>Montant TND</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($ventes as $vente)
                                            <tr>
                                                <td>{{ $vente->id }}</td>
                                                <td data-order="{{ $vente->created_at->format('Y-m-d H:i:s') }}">{{ $vente->created_at->format('d/m/Y H:i') }}</td>
                                                <td>{{ $vente->nom }} {{ $vente->prenom }}</td>
                                                <td>{{ $vente->devise }}</td>
                                                <td data-order="{{ $vente->montantDevise }}">{{ number_format($vente->montantDevise, 2) }}</td>
                                                <td data-order="{{ $vente->montantTnd }}">{{ number_format($vente->montantTnd, 3) }}</td>
                                                <td>
                                                    <a href="{{ route('transactions.pdf', ['type' => 'vente', 'id' => $vente->id]) }}" 
                                                       class="btn btn-sm btn-outline-success" title="Télécharger PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info text-center" role="alert">
                                    Aucune transaction de vente enregistrée.
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucune transaction enregistrée</h5>
                        <p class="text-muted">Commencez par créer votre première transaction d'achat ou de vente.</p>
                        <div class="mt-3">
                            <a href="{{ route('achat.form') }}" class="btn btn-primary me-2">
                                <i class="fas fa-shopping-cart me-1"></i>Nouvel Achat
                            </a>
                            <a href="{{ route('vente.form') }}" class="btn btn-success">
                                <i class="fas fa-money-bill-wave me-1"></i>Nouvelle Vente
                            </a>
                            
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Script intégré directement dans la page -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    console.log('Script de filtrage chargé');
    
    // Variables globales pour les tableaux
    let achatsTable, ventesTable;
    let currentDateFilter = null;
    
    // Configuration DataTables commune
    const tableConfig = {
        language: {
            "sProcessing": "Traitement en cours...",
            "sSearch": "Rechercher&nbsp;:",
            "sLengthMenu": "Afficher _MENU_ &eacute;l&eacute;ments",
            "sInfo": "Affichage de l'&eacute;l&eacute;ment _START_ &agrave; _END_ sur _TOTAL_ &eacute;l&eacute;ments",
            "sInfoEmpty": "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
            "sInfoFiltered": "(filtr&eacute; de _MAX_ &eacute;l&eacute;ments au total)",
            "sInfoPostFix": "",
            "sLoadingRecords": "Chargement en cours...",
            "sZeroRecords": "Aucun &eacute;l&eacute;ment &agrave; afficher",
            "sEmptyTable": "Aucune donn&eacute;e disponible dans le tableau",
            "oPaginate": {
                "sFirst": "Premier",
                "sPrevious": "Pr&eacute;c&eacute;dent",
                "sNext": "Suivant",
                "sLast": "Dernier"
            },
            "oAria": {
                "sSortAscending": ": activer pour trier la colonne par ordre croissant",
                "sSortDescending": ": activer pour trier la colonne par ordre d&eacute;croissant"
            }
        },
        responsive: true,
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, -1], [10, 15, 25, 50, "Tous"]],
        order: [[1, 'desc']], // Trier par date décroissante
        columnDefs: [
            {
                targets: [4, 5], // Colonnes montants
                className: 'text-end'
            },
            {
                targets: [6], // Colonne actions
                orderable: false,
                searchable: false
            }
        ],
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        searching: true
    };

    // Initialiser les tableaux si ils existent
    if ($('#achatsTable').length) {
        achatsTable = $('#achatsTable').DataTable(tableConfig);
        console.log('Tableau achats initialisé');
    }
    
    if ($('#ventesTable').length) {
        ventesTable = $('#ventesTable').DataTable(tableConfig);
        console.log('Tableau ventes initialisé');
    }

    // Fonction pour obtenir le tableau actif
    function getActiveTable() {
        const activeTab = $('.nav-link.active').attr('aria-controls');
        if (activeTab === 'achats' && achatsTable) {
            return achatsTable;
        } else if (activeTab === 'ventes' && ventesTable) {
            return ventesTable;
        }
        return null;
    }

    // Fonction de filtrage par date
    function applyDateFilter() {
        const dateFrom = $('#dateFrom').val();
        const dateTo = $('#dateTo').val();
        
        console.log('Filtrage par date:', dateFrom, 'à', dateTo);

        // Supprimer le filtre précédent
        if (currentDateFilter) {
            $.fn.dataTable.ext.search.splice($.fn.dataTable.ext.search.indexOf(currentDateFilter), 1);
        }

        if (dateFrom || dateTo) {
            // Créer un nouveau filtre
            currentDateFilter = function(settings, data, dataIndex) {
                const dateStr = data[1]; // Colonne date
                const rowDate = new Date(dateStr.split(' ')[0].split('/').reverse().join('-'));
                
                const fromDate = dateFrom ? new Date(dateFrom) : new Date('1900-01-01');
                const toDate = dateTo ? new Date(dateTo) : new Date('2100-12-31');
                
                return rowDate >= fromDate && rowDate <= toDate;
            };
            
            $.fn.dataTable.ext.search.push(currentDateFilter);
        }

        // Redessiner tous les tableaux
        if (achatsTable) achatsTable.draw();
        if (ventesTable) ventesTable.draw();
    }

  


    // Gestionnaires d'événements
    $('#dateFrom, #dateTo').on('change', function() {
        console.log('Changement de date détecté');
        applyDateFilter();
    });

    $('#globalSearch').on('keyup', function() {
        clearTimeout(window.searchTimeout);
        window.searchTimeout = setTimeout(function() {
            applyGlobalSearch();
        }, 300);
    });

    // Bouton effacer - CORRIGÉ
    $('#clearFilters').on('click', function() {
        console.log('Bouton effacer cliqué');
        
        // Réinitialiser les champs
        $('#dateFrom').val('');
        $('#dateTo').val('');
        $('#globalSearch').val('');
        
        // Supprimer le filtre de date
        if (currentDateFilter) {
            $.fn.dataTable.ext.search.splice($.fn.dataTable.ext.search.indexOf(currentDateFilter), 1);
            currentDateFilter = null;
        }
        
        // Effacer la recherche et redessiner tous les tableaux
        if (achatsTable) {
            achatsTable.search('').draw();
        }
        if (ventesTable) {
            ventesTable.search('').draw();
        }
        
        // Notification
        showNotification('Filtres effacés', 'info');
    });

    // Gestionnaire pour les changements d'onglets
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function() {
        setTimeout(function() {
            const activeTable = getActiveTable();
            if (activeTable) {
                activeTable.columns.adjust();
                const searchTerm = $('#globalSearch').val();
                if (searchTerm) {
                    activeTable.search(searchTerm).draw();
                }
            }
        }, 100);
    });

    // Fonction pour afficher les notifications
    function showNotification(message, type) {
        type = type || 'success';
        const alertClass = type === 'success' ? 'alert-success' : 
                          type === 'error' ? 'alert-danger' : 'alert-info';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 250px;" role="alert">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 
                                  type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('body').append(alertHtml);
        
        // Auto-hide après 3 secondes
        setTimeout(function() {
            $('.alert').fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }

    // Raccourci clavier Enter pour la recherche
    $('#globalSearch').on('keypress', function(e) {
        if (e.which === 13) {
            applyGlobalSearch();
        }
    });

    console.log('Système de filtrage initialisé avec succès');
});
</script>
@endsection
