@extends('layouts.app')

@section('title', 'Formulaire de Vente - BTL Change')

@section('styles')
<link href="{{ asset('css/vente-form.css') }}" rel="stylesheet">
<style>
.invalid-feedback {
    display: block !important;
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}
.form-control.is-invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}
.form-select.is-invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card form-card">
            <div class="card-header">
                <h2><i class="fas fa-money-bill-wave me-2"></i>Formulaire de Transaction de Vente</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('vente.store') }}" method="POST" id="venteForm" novalidate>
                    @csrf
                    
                    <!-- Informations de Transaction -->
                    <div class="form-section">
                        <h4><i class="fas fa-info-circle me-2"></i>Informations de Transaction</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="codeTransaction" class="form-label">Code Transaction</label>
                             
                                    <input type="text" class="form-control" id="codeTransaction" value="250" disabled>
                                    <input type="hidden" name="codeTransaction" value="250">

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="caisse" class="form-label">Caisse</label>

                                    <input type="text" class="form-control" id="caisse" value="0180" disabled>
                                    <input type="hidden" name="caisse" value="250">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nom" name="nom" required
                                        pattern="[A-Za-zÀ-ÿ\s\-]+" 
                                        oninput="this.value = this.value.replace(/[^A-Za-zÀ-ÿ\s\-]/g, '')"
                                        title="Seules les lettres sont autorisées.">
                                    <div class="invalid-feedback" id="nom-error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" required
                                        pattern="[A-Za-zÀ-ÿ\s\-]+" 
                                        oninput="this.value = this.value.replace(/[^A-Za-zÀ-ÿ\s\-]/g, '')"
                                        title="Seules les lettres sont autorisées.">
                                    <div class="invalid-feedback" id="prenom-error"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations de Change -->
                    <div class="form-section">
                        <h4><i class="fas fa-exchange-alt me-2"></i>Informations de Change</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="devise" class="form-label">Devise <span class="text-danger">*</span></label>
                                    <select class="form-select" id="devise" name="devise" required>
                                        <option value="">Sélectionner une devise</option>
                                        <option value="USD">USD - Dollar Américain</option>
                                        <option value="EUR">EUR - Euro</option>
                                        <option value="GBP">GBP - Livre Sterling</option>
                                        <option value="SAR">SAR - Riyal Saoudien</option>
                                        <option value="AED">AED - Dirham des EAU</option>
                                        <option value="CAD">CAD - Dollar Canadien</option>
                                        <option value="CHF">CHF - Franc Suisse</option>
                                        <option value="JPY">JPY - Yen Japonais</option>
                                        <option value="SEK">SEK - Couronne Suédoise</option>
                                        <option value="NOK">NOK - Couronne Norvégienne</option>
                                        <option value="DKK">DKK - Couronne Danoise</option>
                                        <option value="QAR">QAR - Riyal Qatarien</option>
                                    </select>
                                    <div class="invalid-feedback" id="devise-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="montantDevise" class="form-label">Montant Devise <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="montantDevise" name="montantDevise"
                                        required inputmode="decimal"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                                    <div class="invalid-feedback" id="montantDevise-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                            <div class="form-group">
                            <div class="form-group">
                                <label for="compteCaisseDevise" class="form-label">Compte Caisse Devise</label>
                                <input type="text"
                                    class="form-control"
                                    id="compteCaisseDevise"
                                    value="TND1000101801080"
                                    disabled>
                                <input type="hidden"
                                    name="compteCaisseDevise"
                                    value="TND1000101801080">
                            </div>

                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="modechange" class="form-label">Mode de Change <span class="text-danger">*</span></label>
                                    <select class="form-select" id="modechange" name="modechange" required>
                                        <option value="">Sélectionner</option>
                                        <option value="normal">Normal</option>
                                        <option value="preferentiel">Préférentiel</option>
                                        <option value="special">Spécial</option>
                                    </select>
                                    <div class="invalid-feedback" id="modechange-error"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="coursDeChange" class="form-label">
                                        Cours de Change 
                                        <span class="badge bg-info ms-1" id="rateStatus">API</span>
                                    </label>
                                    <div class="input-group">
                                   <!-- Champ visible, grisé mais non soumis -->
                                        <input type="text" id="coursDeChange" value="" disabled class="form-control">

                                        <!-- Champ caché, soumis avec la même valeur -->
                                        <input type="hidden" name="coursDeChange" id="hiddenCoursDeChange" value="">

                                        <button type="button" class="btn btn-outline-primary" id="refreshRate">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted" id="rateInfo">Taux automatique via API</small>
                                    <div class="invalid-feedback" id="coursDeChange-error"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="montantTndSimulation" class="form-label">Montant TND (Simulation)</label>
                                    <input type="number"
                                            step="0.01"
                                            class="form-control"
                                            id="montantTndSimulation"
                                            
                                            disabled>
                                            <input type="hidden" name="montantTndSimulation" id="hiddenMontantTndSimulation" value="">

                                           

                                </div>
                            </div>
                            <div class="col-md-3">
                            <div class="form-group">
                                <label for="montantTnd" class="form-label">Montant TND</label>

                                <!-- Champ grisé, non modifiable -->
                                <input type="number" step="0.01" class="form-control" id="montantTnd"  disabled>

                                <!-- Champ caché soumis à Laravel -->
                                <input type="hidden" name="montantTnd" id="hiddenMontantTnd" value="">
                            </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                            <div class="form-group">
                                <label for="deviseLocal" class="form-label">Devise Locale</label>

                                <!-- Champ grisé à l’écran -->
                                <input type="text" class="form-control" id="deviseLocal" value="TND" disabled>

                                <!-- Champ caché qui sera soumis -->
                                <input type="hidden" name="deviseLocal" id="hiddenDeviseLocal" value="TND">
                            </div>

                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="PaysOrigineDevise" class="form-label">Pays Origine Devise <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="PaysOrigineDevise" name="PaysOrigineDevise" required
                                        pattern="[A-Za-zÀ-ÿ\s\-]+" 
                                        oninput="this.value = this.value.replace(/[^A-Za-zÀ-ÿ\s\-]/g, '')"
                                        title="Seules les lettres sont autorisées.">
                                    <div class="invalid-feedback" id="PaysOrigineDevise-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                            <div class="form-group">
                                    <label for="compteCaisseTND" class="form-label">Compte Caisse TND</label>

                                    <!-- Grisé et désactivé -->
                                    <input type="text" class="form-control" id="compteCaisseTND" value="TND1000101801080" disabled>

                                    <!-- Caché mais soumis -->
                                    <input type="hidden" name="compteCaisseTND" id="hiddenCompteCaisseTND" value="TND1000101801080">
                                </div>

                                                            </div>
                        </div>
                    </div>

                    <!-- Informations Personnel -->
                    <div class="form-section">
                        <h4><i class="fas fa-user me-2"></i>Informations Personnel</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="matriculePersonnelBmtn" class="form-label">Matricule Personnel BTL <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="matriculePersonnelBmtn" name="matriculePersonnelBmtn" required>
                                    <div class="invalid-feedback" id="matriculePersonnelBmtn-error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="datenaissance" class="form-label">Date de Naissance <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="datenaissance" name="datenaissance" required>
                                    <div class="invalid-feedback" id="datenaissance-error"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Nationalite" class="form-label">Nationalité <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="Nationalite" name="Nationalite" required
                                        pattern="[A-Za-zÀ-ÿ\s\-]+" 
                                        oninput="this.value = this.value.replace(/[^A-Za-zÀ-ÿ\s\-]/g, '')"
                                        title="Seules les lettres sont autorisées.">
                                    <div class="invalid-feedback" id="Nationalite-error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="paysdestdev" class="form-label">Pays Destination Devise <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="paysdestdev" name="paysdestdev" required
                                        pattern="[A-Za-zÀ-ÿ\s\-]+" 
                                        oninput="this.value = this.value.replace(/[^A-Za-zÀ-ÿ\s\-]/g, '')"
                                        title="Seules les lettres sont autorisées.">
                                    <div class="invalid-feedback" id="paysdestdev-error"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="adresse" class="form-label">Adresse <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="adresse" name="adresse" rows="2" required></textarea>
                            <div class="invalid-feedback" id="adresse-error"></div>
                        </div>
                    </div>

                    <!-- Pièces d'Identité -->
                    <div class="form-section">
                        <h4><i class="fas fa-id-card me-2"></i>Pièces d'Identité</h4>
                        
                        <!-- CIN -->
                        <div class="row">
                            <div class="col-12">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="cin" name="cin" value="1">
                                    <label class="form-check-label" for="cin">
                                        <strong>CIN (Carte d'Identité Nationale)</strong>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="naturePid1" class="form-label">Nature PID (CIN) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="naturePid1" name="naturePid1" required>
                                    <div class="invalid-feedback" id="naturePid1-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="numeroCin" class="form-label">Numéro CIN <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="numeroCin" name="numeroCin" required
                                        pattern="^[0-9]{8}$"
                                        inputmode="numeric"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        placeholder="ex: 12345678"
                                        title="Le numéro CIN doit contenir exactement 8 chiffres.">
                                    <div class="invalid-feedback" id="numeroCin-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dateDelivrance1" class="form-label">Date de Délivrance CIN <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="dateDelivrance1" name="dateDelivrance1" required>
                                    <div class="invalid-feedback" id="dateDelivrance1-error"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Passeport -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="pass" name="pass" value="1">
                                    <label class="form-check-label" for="pass">
                                        <strong>Passeport</strong>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="naturePid2" class="form-label">Nature PID (Passeport) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="naturePid2" name="naturePid2" required>
                                    <div class="invalid-feedback" id="naturePid2-error"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="numeroPasseport" class="form-label">Numéro Passeport <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="numeroPasseport" name="numeroPasseport" required>
                                    <div class="invalid-feedback" id="numeroPasseport-error"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="dateDelivrance2" class="form-label">Date de Délivrance <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="dateDelivrance2" name="dateDelivrance2" required>
                                    <div class="invalid-feedback" id="dateDelivrance2-error"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="dateValidite" class="form-label">Date de Validité <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="dateValidite" name="dateValidite" required>
                                    <div class="invalid-feedback" id="dateValidite-error"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations Complémentaires -->
                    <div class="form-section">
                        <h4><i class="fas fa-clipboard-list me-2"></i>Informations Complémentaires</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="originesDesFonds" class="form-label">Origines des Fonds <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="originesDesFonds" name="originesDesFonds" required>
                                    <div class="invalid-feedback" id="originesDesFonds-error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="motif" class="form-label">Motif <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="motif" name="motif" required>
                                    <div class="invalid-feedback" id="motif-error"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="coupure1" class="form-label">Coupure 1 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="coupure1" name="coupure1" required>
                                    <div class="invalid-feedback" id="coupure1-error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombreDeCoupure1" class="form-label">Nombre de Coupures 1 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nombreDeCoupure1" name="nombreDeCoupure1" required>
                                    <div class="invalid-feedback" id="nombreDeCoupure1-error"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="codeBalancePaiement" class="form-label">Code Balance Paiement <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="codeBalancePaiement" name="codeBalancePaiement" required>
                                    <div class="invalid-feedback" id="codeBalancePaiement-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="destination" class="form-label">Destination <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="destination" name="destination" required>
                                    <div class="invalid-feedback" id="destination-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="codeDestination" class="form-label">Code Pays Destination <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="codeDestination" name="codeDestination" required>
                                    <div class="invalid-feedback" id="codeDestination-error"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="libelle" class="form-label">Libellé Opération <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="libelle" name="libelle" required>
                            <div class="invalid-feedback" id="libelle-error"></div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg me-3">
                            <i class="fas fa-save me-2"></i>
                            Enregistrer la Transaction
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-times me-2"></i>
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let exchangeRates = {};
    
    // Éléments DOM
    const deviseSelect = document.getElementById('devise');
    const montantDevise = document.getElementById('montantDevise');
    const hiddenCoursDeChange = document.getElementById('hiddenCoursDeChange');
    const coursDeChange = document.getElementById('coursDeChange');
    const montantTnd = document.getElementById('montantTnd');
    const hiddenMontantTnd = document.getElementById('hiddenMontantTnd');
    const montantTndSimulation = document.getElementById('montantTndSimulation');
    const hiddenMontantTndSimulation = document.getElementById('hiddenMontantTndSimulation');
    const refreshBtn = document.getElementById('refreshRate');
    const rateStatus = document.getElementById('rateStatus');
    const rateInfo = document.getElementById('rateInfo');
    
    // Charger les taux de change
    loadExchangeRates();
    
    // Event listeners
    deviseSelect.addEventListener('change', updateExchangeRate);
    montantDevise.addEventListener('input', calculateTND);
    refreshBtn.addEventListener('click', refreshExchangeRates);
    
    // Validation en temps réel pour tous les champs obligatoires
    setupRealTimeValidation();
    
    // Soumission du formulaire
    document.getElementById('venteForm').addEventListener('submit', handleSubmit);
    
    async function loadExchangeRates() {
        try {
            rateStatus.className = 'badge bg-warning ms-1';
            rateStatus.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            const response = await fetch('/api/exchange-rates');
            const data = await response.json();
            
            if (data.success) {
                exchangeRates = data.data.rates;
                rateStatus.className = 'badge bg-success ms-1';
                rateStatus.textContent = 'OK';
                rateInfo.textContent = `Mis à jour: ${new Date().toLocaleTimeString()}`;
                
                if (deviseSelect.value) updateExchangeRate();
            }
        } catch (error) {
            rateStatus.className = 'badge bg-danger ms-1';
            rateStatus.textContent = 'Erreur';
        }
    }
    
    async function refreshExchangeRates() {
        refreshBtn.disabled = true;
        refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        await loadExchangeRates();
        refreshBtn.disabled = false;
        refreshBtn.innerHTML = '<i class="fas fa-sync-alt"></i>';
    }
    
    function updateExchangeRate() {
        const currency = deviseSelect.value;
        if (!currency || !exchangeRates) return;
        
        const rate = 1 / (exchangeRates[currency] || 1);
        coursDeChange.value = rate.toFixed(4);
        hiddenCoursDeChange.value = rate.toFixed(4);
        calculateTND();
    }
    
    function calculateTND() {
        const montant = parseFloat(montantDevise.value) || 0;
        const cours = parseFloat(coursDeChange.value) || 0;
        const resultat = (montant * cours).toFixed(3);
        
        montantTnd.value = resultat;
        hiddenMontantTnd.value = resultat;
        montantTndSimulation.value = resultat;
        hiddenMontantTndSimulation.value = resultat;
    }
    
    // Configuration de la validation en temps réel
    function setupRealTimeValidation() {
        // Liste des champs obligatoires avec leurs messages d'erreur
        const requiredFields = {
            'nom': 'Le nom est obligatoire',
            'prenom': 'Le prénom est obligatoire',
            'devise': 'La devise est obligatoire',
            'montantDevise': 'Le montant en devise est obligatoire',
            'modechange': 'Le mode de change est obligatoire',
            'PaysOrigineDevise': 'Le pays d\'origine de la devise est obligatoire',
            'matriculePersonnelBmtn': 'Le matricule personnel BTL est obligatoire',
            'datenaissance': 'La date de naissance est obligatoire',
            'Nationalite': 'La nationalité est obligatoire',
            'paysdestdev': 'Le pays de destination de la devise est obligatoire',
            'adresse': 'L\'adresse est obligatoire',
            'naturePid1': 'La nature PID (CIN) est obligatoire',
            'numeroCin': 'Le numéro CIN est obligatoire',
            'dateDelivrance1': 'La date de délivrance CIN est obligatoire',
            'naturePid2': 'La nature PID (Passeport) est obligatoire',
            'numeroPasseport': 'Le numéro de passeport est obligatoire',
            'dateDelivrance2': 'La date de délivrance du passeport est obligatoire',
            'dateValidite': 'La date de validité est obligatoire',
            'originesDesFonds': 'Les origines des fonds sont obligatoires',
            'motif': 'Le motif est obligatoire',
            'coupure1': 'La coupure 1 est obligatoire',
            'nombreDeCoupure1': 'Le nombre de coupures 1 est obligatoire',
            'codeBalancePaiement': 'Le code balance paiement est obligatoire',
            'destination': 'La destination est obligatoire',
            'codeDestination': 'Le code pays destination est obligatoire',
            'libelle': 'Le libellé opération est obligatoire'
        };
        
        // Ajouter les événements de validation pour chaque champ
        Object.keys(requiredFields).forEach(fieldName => {
            const field = document.getElementById(fieldName);
            if (field) {
                // Validation au blur (perte de focus)
                field.addEventListener('blur', function() {
                    validateField(this, requiredFields[fieldName]);
                });
                
                // Effacer l'erreur lors de la saisie
                field.addEventListener('input', function() {
                    clearFieldError(this);
                });
            }
        });
        
        // Validations spéciales
        document.getElementById('montantDevise').addEventListener('blur', validateAmount);
        document.getElementById('numeroCin').addEventListener('blur', validateCIN);
        document.getElementById('datenaissance').addEventListener('change', validateBirthDate);
        document.getElementById('dateDelivrance1').addEventListener('change', validateDeliveryDate);
        document.getElementById('dateDelivrance2').addEventListener('change', validatePassportDelivery);
        document.getElementById('dateValidite').addEventListener('change', validateValidityDate);
    }
    
    // Fonction générique de validation des champs
    function validateField(field, message) {
        const value = field.value.trim();
        
        if (!value) {
            showFieldError(field, message);
            return false;
        } else {
            clearFieldError(field);
            return true;
        }
    }
    
    // Afficher une erreur sur un champ
    function showFieldError(field, message) {
        const errorElement = document.getElementById(field.id + '-error');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }
        field.classList.add('is-invalid');
    }
    
    // Effacer l'erreur d'un champ
    function clearFieldError(field) {
        const errorElement = document.getElementById(field.id + '-error');
        if (errorElement) {
            errorElement.textContent = '';
            errorElement.style.display = 'none';
        }
        field.classList.remove('is-invalid');
    }
    
    // Validations spécifiques
    function validateAmount() {
        const value = parseFloat(this.value);
        
        if (!this.value.trim()) {
            showFieldError(this, 'Le montant en devise est obligatoire');
            return false;
        } else if (isNaN(value) || value <= 0) {
            showFieldError(this, 'Le montant doit être un nombre positif');
            return false;
        } else {
            clearFieldError(this);
            return true;
        }
    }
    
    function validateCIN() {
        const cin = this.value.trim();
        
        if (!cin) {
            showFieldError(this, 'Le numéro CIN est obligatoire');
            return false;
        } else if (!/^\d{8}$/.test(cin)) {
            showFieldError(this, 'Le CIN doit contenir exactement 8 chiffres');
            return false;
        } else {
            clearFieldError(this);
            return true;
        }
    }
    
    function validateBirthDate() {
        if (!this.value) {
            showFieldError(this, 'La date de naissance est obligatoire');
            return false;
        }
        
        const birthDate = new Date(this.value);
        const today = new Date();
        const age = today.getFullYear() - birthDate.getFullYear();
        
        if (birthDate > today) {
            showFieldError(this, 'La date de naissance ne peut pas être dans le futur');
            return false;
        } else if (age < 18) {
            showFieldError(this, 'L\'âge minimum requis est de 18 ans');
            return false;
        } else {
            clearFieldError(this);
            return true;
        }
    }
    
    function validateDeliveryDate() {
        if (!this.value) {
            showFieldError(this, 'La date de délivrance CIN est obligatoire');
            return false;
        }
        
        const deliveryDate = new Date(this.value);
        const today = new Date();
        
        if (deliveryDate > today) {
            showFieldError(this, 'La date de délivrance ne peut pas être dans le futur');
            return false;
        } else {
            clearFieldError(this);
            return true;
        }
    }
    
    function validatePassportDelivery() {
        if (!this.value) {
            showFieldError(this, 'La date de délivrance du passeport est obligatoire');
            return false;
        }
        
        const deliveryDate = new Date(this.value);
        const today = new Date();
        
        if (deliveryDate > today) {
            showFieldError(this, 'La date de délivrance ne peut pas être dans le futur');
            return false;
        } else {
            clearFieldError(this);
            return true;
        }
    }
    
    function validateValidityDate() {
        if (!this.value) {
            showFieldError(this, 'La date de validité est obligatoire');
            return false;
        }
        
        const validityDate = new Date(this.value);
        const deliveryDate = new Date(document.getElementById('dateDelivrance2').value);
        const today = new Date();
        
        if (validityDate < today) {
            showFieldError(this, 'Le document est expiré');
            return false;
        } else if (deliveryDate && validityDate <= deliveryDate) {
            showFieldError(this, 'La date de validité doit être postérieure à la date de délivrance');
            return false;
        } else {
            clearFieldError(this);
            return true;
        }
    }
    
    // Gestion de la soumission du formulaire
    function handleSubmit(e) {
        e.preventDefault();
        
        let isFormValid = true;
        
        // Valider tous les champs obligatoires
        const requiredFields = [
            'nom', 'prenom', 'devise', 'montantDevise', 'modechange', 'PaysOrigineDevise',
            'matriculePersonnelBmtn', 'datenaissance', 'Nationalite', 'paysdestdev', 'adresse',
            'naturePid1', 'numeroCin', 'dateDelivrance1', 'naturePid2', 'numeroPasseport',
            'dateDelivrance2', 'dateValidite', 'originesDesFonds', 'motif', 'coupure1',
            'nombreDeCoupure1', 'codeBalancePaiement', 'destination', 'codeDestination', 'libelle'
        ];
        
        requiredFields.forEach(fieldName => {
            const field = document.getElementById(fieldName);
            if (field && !field.value.trim()) {
                const messages = {
                    'nom': 'Le nom est obligatoire',
                    'prenom': 'Le prénom est obligatoire',
                    'devise': 'La devise est obligatoire',
                    'montantDevise': 'Le montant en devise est obligatoire',
                    'modechange': 'Le mode de change est obligatoire',
                    'PaysOrigineDevise': 'Le pays d\'origine de la devise est obligatoire',
                    'matriculePersonnelBmtn': 'Le matricule personnel BTL est obligatoire',
                    'datenaissance': 'La date de naissance est obligatoire',
                    'Nationalite': 'La nationalité est obligatoire',
                    'paysdestdev': 'Le pays de destination de la devise est obligatoire',
                    'adresse': 'L\'adresse est obligatoire',
                    'naturePid1': 'La nature PID (CIN) est obligatoire',
                    'numeroCin': 'Le numéro CIN est obligatoire',
                    'dateDelivrance1': 'La date de délivrance CIN est obligatoire',
                    'naturePid2': 'La nature PID (Passeport) est obligatoire',
                    'numeroPasseport': 'Le numéro de passeport est obligatoire',
                    'dateDelivrance2': 'La date de délivrance du passeport est obligatoire',
                    'dateValidite': 'La date de validité est obligatoire',
                    'originesDesFonds': 'Les origines des fonds sont obligatoires',
                    'motif': 'Le motif est obligatoire',
                    'coupure1': 'La coupure 1 est obligatoire',
                    'nombreDeCoupure1': 'Le nombre de coupures 1 est obligatoire',
                    'codeBalancePaiement': 'Le code balance paiement est obligatoire',
                    'destination': 'La destination est obligatoire',
                    'codeDestination': 'Le code pays destination est obligatoire',
                    'libelle': 'Le libellé opération est obligatoire'
                };
                
                showFieldError(field, messages[fieldName]);
                isFormValid = false;
            }
        });
        
        // Validations spéciales
        if (!validateAmount.call(montantDevise)) isFormValid = false;
        if (!validateCIN.call(document.getElementById('numeroCin'))) isFormValid = false;
        if (!validateBirthDate.call(document.getElementById('datenaissance'))) isFormValid = false;
        if (!validateDeliveryDate.call(document.getElementById('dateDelivrance1'))) isFormValid = false;
        if (!validatePassportDelivery.call(document.getElementById('dateDelivrance2'))) isFormValid = false;
        if (!validateValidityDate.call(document.getElementById('dateValidite'))) isFormValid = false;
        
        // Vérifier le cours de change
        if (!coursDeChange.value || parseFloat(coursDeChange.value) <= 0) {
            showFieldError(coursDeChange, 'Le cours de change est obligatoire');
            isFormValid = false;
        }
        
        if (isFormValid) {
            // Activer les champs disabled avant soumission
            document.getElementById('codeTransaction').disabled = false;
            document.getElementById('caisse').disabled = false;
            document.getElementById('compteCaisseDevise').disabled = false;
            document.getElementById('deviseLocal').disabled = false;
            document.getElementById('compteCaisseTND').disabled = false;
            document.getElementById('montantTndSimulation').disabled = false;
            document.getElementById('montantTnd').disabled = false;
            
            this.submit();
        } else {
            // Faire défiler vers le premier champ avec erreur
            const firstError = document.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
            
            // Afficher une notification générale
            if (typeof BTL !== 'undefined' && BTL.notifications) {
                BTL.notifications.show('Veuillez corriger les erreurs dans le formulaire', 'danger');
            } else {
                alert('Veuillez corriger les erreurs dans le formulaire');
            }
        }
    }
});
</script>
@endsection
