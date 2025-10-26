@extends('layouts.app')

@section('title', 'Dashboard - BTL Change')

@section('styles')
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="dashboard-container">
    <div class="container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="dashboard-title">
                        <i class="fas fa-tachometer-alt me-3"></i>
                        Dashboard BTL Change
                    </h1>
                    <p class="dashboard-subtitle">Gestion moderne des opérations de change</p>
                </div>
                
            </div>
        </div>

        <!-- Transactions Récentes -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="recent-transactions">
                    <div class="recent-transactions-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="section-title mb-0">
                                <i class="fas fa-history"></i>
                                Les six dernières transactions
                            </h4>
                            <a href="{{ route('transactions.list') }}" class="btn btn-outline-primary btn-sm btn-modern">
                                <i class="fas fa-list me-1"></i>
                                Voir Tout
                            </a>
                        </div>
                    </div>
                    <div class="recent-transactions-body">
                        @if(($recentAchats && $recentAchats->count() > 0) || ($recentVentes && $recentVentes->count() > 0))
                            <div class="row">
                                <!-- Achats -->
                                <div class="col-md-6">
                                <h6 style="color: #023f2d;" class="mb-3 fw-bold">
                                        <i class="fas fa-shopping-cart me-2"></i>
                                        Les trois derniers achats
                                    </h6>
                                        
                                    @if($recentAchats && $recentAchats->count() > 0)
                                        @foreach($recentAchats->take(3) as $achat)
                                        <div class="transaction-item">
                                            <div class="transaction-name">{{ $achat->NomBeneficiare }} {{ $achat->Prenomeneficiare }}</div>
                                            <div class="transaction-details">
                                                {{ $achat->montantDevise }} {{ $achat->devise }} → {{ number_format($achat->montantTnd, 3) }} TND
                                            </div>
                                            <div class="transaction-meta">
                                                <span class="transaction-date">{{ $achat->created_at->format('d/m/Y H:i') }}</span>
                                                <a href="{{ route('transactions.pdf', ['type' => 'achat', 'id' => $achat->id]) }}" 
                                                       class="btn btn-sm btn-outline-primary btn-modern" title="Télécharger PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                            </div>
                                        </div>
                                        @endforeach
                                    @else
                                        <div class="text-muted text-center py-3">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                            Aucun achat récent
                                        </div>
                                    @endif
                                  

                                </div>
                                
                                <!-- Ventes -->
                                <div class="col-md-6">
                                <h6 style="color: #023f2d;" class="mb-3 fw-bold">
                                <i class="fas fa-shopping-cart me-2"></i>
                                Les trois derniers achats
                            </h6>

                                    @if($recentVentes && $recentVentes->count() > 0)
                                        @foreach($recentVentes->take(3) as $vente)
                                        <div class="transaction-item">
                                            <div class="transaction-name">{{ $vente->nom }} {{ $vente->prenom }}</div>
                                            <div class="transaction-details">
                                                {{ $vente->montantDevise }} {{ $vente->devise }} → {{ number_format($vente->montantTnd, 3) }} TND
                                            </div>
                                            <div class="transaction-meta">
                                                <span class="transaction-date">{{ $vente->created_at->format('d/m/Y H:i') }}</span>
                                                <a href="{{ route('transactions.pdf', ['type' => 'vente', 'id' => $vente->id]) }}" 
                                                class="btn btn-sm btn-outline-primary btn-modern" title="Télécharger PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                            </div>
                                        </div>
                                        @endforeach
                                    @else
                                        <div class="text-muted text-center py-3">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                            Aucune vente récente
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <h5 class="empty-state-title">Aucune transaction récente</h5>
                                <p class="empty-state-description">
                                    Commencez par créer votre première transaction pour voir l'activité ici
                                </p>
                                <div class="mt-3">
                                    <a href="{{ route('achat.form') }}" class="btn btn-primary btn-modern me-3">
                                        <i class="fas fa-shopping-cart me-2"></i>Nouvelle Transaction d'Achat
                                    </a>
                                    <a href="{{ route('vente.form') }}" class="btn btn-success btn-modern">
                                        <i class="fas fa-money-bill-wave me-2"></i>Nouvelle Transaction de Vente
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card primary">
                    <div class="stat-icon primary">
                        <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                    </div>
                    <div class="stat-number">{{ $totalAchats ?? 0 }}</div>
                    <div class="stat-label">Transactions d'achat de cette semaine</div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i>
                        +{{ $achatsAujourdhui ?? 0 }} aujourd'hui
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card success">
                    <div class="stat-icon success">
                        <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                    </div>
                    <div class="stat-number">{{ $totalVentes ?? 0 }}</div>
                    <div class="stat-label">Transactions de vente de cette semaine</div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i>
                        +{{ $ventesAujourdhui ?? 0 }} aujourd'hui
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card warning">
                    <div class="stat-icon warning">
                        <i class="fas fa-coins fa-2x text-warning"></i>
                    </div>
                    <div class="stat-number">{{ number_format($volumeTotal ?? 0, 0) }}</div>
                    <div class="stat-label">Volume Total (TND) <br><br>
                    </div>
                    <div class="stat-change">
                        <i class="fas fa-calendar-alt"></i>
                        Ce mois
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card info">
                    <div class="stat-icon info">
                        <i class="fas fa-exchange-alt fa-2x text-info"></i>
                    </div>
                    <div class="stat-number">{{ $devisesActives ?? 0 }}</div>
                    <div class="stat-label">Devises Actives</div>
                    <br>
                    <div class="stat-change">
                        <i class="fas fa-globe"></i>
                        En circulation
                    </div>
                </div>
            </div>
        </div>

        <!-- Répartition Devises -->
        <div class="row">
            <div class="col-12">
                <div class="recent-transactions">
                    <div class="recent-transactions-header">
                        <h4 class="section-title mb-0">
                            <i class="fas fa-chart-pie"></i>
                            Répartition par Devise
                        </h4>
                    </div>
                    <div class="recent-transactions-body">
                        @if($devisesStats && count($devisesStats) > 0)
                            <div class="row g-4">
                                @foreach($devisesStats as $devise => $stats)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="currency-stat">
                                        <div class="currency-code">{{ $devise }}</div>
                                        <div class="currency-transactions">{{ $stats['count'] }} transactions</div>
                                        <div class="currency-volume">{{ number_format($stats['volume'], 0) }} TND</div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-coins"></i>
                                </div>
                                <h5 class="empty-state-title">Aucune donnée de devise</h5>
                                <p class="empty-state-description">
                                    Les statistiques par devise apparaîtront ici après vos premières transactions
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Rapides -->
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="action-card primary">
                    <div class="action-header">
                        <div class="action-icon primary">
                            <i class="fas fa-shopping-cart text-primary"></i>
                        </div>
                        <div>
                            <h5 class="action-title">Transaction d'Achat</h5>
                            <p class="action-subtitle">Acheter des devises étrangères</p>
                        </div>
                    </div>
                    <p class="action-description">
                        Effectuer une nouvelle transaction d'achat de devises avec tous les détails
                        du bénéficiaire et validation automatique des taux de change.
                    </p>
                    <a href="{{ route('achat.form') }}" class="btn btn-primary btn-modern">
                        <i class="fas fa-plus me-2"></i>
                        Nouvelle Transaction d'Achat
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="action-card success">
                    <div class="action-header">
                        <div class="action-icon success">
                            <i class="fas fa-money-bill-wave text-success"></i>
                        </div>
                        <div>
                            <h5 class="action-title">Transaction de Vente</h5>
                            <p class="action-subtitle">Vendre des devises étrangères</p>
                        </div>
                    </div>
                    <p class="action-description">
                        Effectuer une nouvelle transaction de vente de devises avec validation
                        des pièces d'identité et calcul automatique des montants.
                    </p>
                    <a href="{{ route('vente.form') }}" class="btn btn-success btn-modern">
                        <i class="fas fa-plus me-2"></i>
                        Nouvelle Transaction de Vente
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
