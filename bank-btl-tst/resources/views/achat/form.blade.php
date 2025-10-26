@extends('layouts.app')

@section('title', 'Formulaire d\'Achat - BTL Change')

@section('styles')
<link href="{{ asset('css/achat-form.css') }}" rel="stylesheet">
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
                <h2><i class="fas fa-shopping-cart me-2"></i>Formulaire de Transaction d'Achat</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('achat.store') }}" method="POST" id="achatForm" novalidate>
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
                                    <input type="hidden" name="caisse" value="0180">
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
                                    <label for="coursDeChange" class="form-label">
                                        Cours de Change 
                                        <span class="badge bg-info ms-1" id="rateStatus">API</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="number"
                                            step="0.0001"
                                            class="form-control"
                                            id="coursDeChange"
                                            disabled>
                                        <input type="hidden"
                                            name="coursDeChange"
                                            id="hiddenCoursDeChange"
                                            value="">
                                        <button type="button" class="btn btn-outline-primary" id="refreshRate">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted" id="rateInfo">Taux automatique via API</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="compteCaisseDevise" class="form-label">Compte Caisse Devise</label>
                                    <input type="text"
                                        class="form-control"
                                        id="compteCaisseDevise"
                                        value="TND1000101801080"
                                        disabled>
                                    <input type="hidden"
                                        name="compteCaisseDevise"
                                        id="hiddenCompteCaisseDevise"
                                        value="TND1000101801080">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="montantTnd" class="form-label">Montant TND</label>
                                    <input type="number"
                                        step="0.01"
                                        class="form-control"
                                        id="montantTnd"
                                        value="0.00"
                                        disabled>
                                    <input type="hidden"
                                        name="montantTnd"
                                        id="hiddenMontantTnd"
                                        value="0.00">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="modechange" class="form-label">Mode de Change <span class="text-danger">*</span></label>
                                    <select class="form-select" id="modechange" name="modechange" required>
                                        <option value="">Sélectionner</option>
                                        <option value="normal" selected>Normal</option>
                                        <option value="preferentiel">Préférentiel</option>
                                        <option value="special">Spécial</option>
                                    </select>
                                    <div class="invalid-feedback" id="modechange-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="deviseLocal" class="form-label">Devise Locale</label>
                                    <input type="text"
                                        class="form-control"
                                        id="deviseLocal"
                                        value="TND"
                                        disabled>
                                    <input type="hidden"
                                        name="deviseLocal"
                                        id="hiddenDeviseLocal"
                                        value="TND">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="compteCaisseTND" class="form-label">Compte Caisse TND</label>
                                    <input type="text" class="form-control" id="compteCaisseTND" value="TND1000101801080" disabled>
                                    <input type="hidden" name="compteCaisseTND" id="hiddenCompteCaisseTND" value="TND1000101801080">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails Supplémentaires -->
                    <div class="form-section">
                        <h4><i class="fas fa-file-alt me-2"></i>Détails Supplémentaires</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="TypeConv" class="form-label">Type Convention <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="TypeConv" name="TypeConv" required>
                                    <div class="invalid-feedback" id="TypeConv-error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="PaysOrigineDevise" class="form-label">Pays Origine Devise <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="PaysOrigineDevise" name="PaysOrigineDevise" required>
                                    <div class="invalid-feedback" id="PaysOrigineDevise-error"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="codeBalancePaiement" class="form-label">Code Balance Paiement <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="codeBalancePaiement" name="codeBalancePaiement" required>
                                    <div class="invalid-feedback" id="codeBalancePaiement-error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="libelle" class="form-label">Libellé Opération <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="libelle" name="libelle" required>
                                    <div class="invalid-feedback" id="libelle-error"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails Bénéficiaire -->
                    <div class="form-section">
                        <h4><i class="fas fa-user me-2"></i>Détails Bénéficiaire</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="NomBeneficiare" class="form-label">Nom Bénéficiaire <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="NomBeneficiare" name="NomBeneficiare" required
                                        pattern="[A-Za-zÀ-ÿ\s\-]+" 
                                        oninput="this.value = this.value.replace(/[^A-Za-zÀ-ÿ\s\-]/g, '')"
                                        title="Seules les lettres sont autorisées.">
                                    <div class="invalid-feedback" id="NomBeneficiare-error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Prenomeneficiare" class="form-label">Prénom Bénéficiaire <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="Prenomeneficiare" name="Prenomeneficiare" required
                                        pattern="[A-Za-zÀ-ÿ\s\-]+" 
                                        oninput="this.value = this.value.replace(/[^A-Za-zÀ-ÿ\s\-]/g, '')"
                                        title="Seules les lettres sont autorisées.">
                                    <div class="invalid-feedback" id="Prenomeneficiare-error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="TypePieceIdentite" class="form-label">Type Pièce Identité <span class="text-danger">*</span></label>
                                    <select class="form-select" id="TypePieceIdentite" name="TypePieceIdentite" required>
                                        <option value="">Sélectionner</option>
                                        <option value="CIN">CIN</option>
                                        <option value="Passeport">Passeport</option>
                                        <option value="Permis">Permis de conduire</option>
                                    </select>
                                    <div class="invalid-feedback" id="TypePieceIdentite-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="NumeroPiece" class="form-label">Numéro Pièce Identité <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="NumeroPiece" name="NumeroPiece" required>
                                    <div class="invalid-feedback" id="NumeroPiece-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="nationalitePieceIdentite" class="form-label">Nationalité Pièce Identité <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nationalitePieceIdentite" name="nationalitePieceIdentite" required>
                                    <div class="invalid-feedback" id="nationalitePieceIdentite-error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dateDelivrance" class="form-label">Date de Délivrance <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="dateDelivrance" name="dateDelivrance" required>
                                    <div class="invalid-feedback" id="dateDelivrance-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dateValidite" class="form-label">Date de Validité <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="dateValidite" name="dateValidite" required>
                                    <div class="invalid-feedback" id="dateValidite-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dateNaiss" class="form-label">Date de Naissance <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="dateNaiss" name="dateNaiss" required>
                                    <div class="invalid-feedback" id="dateNaiss-error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Sexe</label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="sexe" id="sexe-none" value="None" checked>
                                            <label class="form-check-label" for="sexe-none">Non spécifié</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="sexe" id="sexe-f" value="F">
                                            <label class="form-check-label" for="sexe-f">Féminin</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="sexe" id="sexe-m" value="M">
                                            <label class="form-check-label" for="sexe-m">Masculin</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="etatCivil" class="form-label">État Civil <span class="text-danger">*</span></label>
                                    <select class="form-select" id="etatCivil" name="etatCivil" required>
                                        <option value="">Sélectionner</option>
                                        <option value="Célibataire">Célibataire</option>
                                        <option value="Marié(e)">Marié(e)</option>
                                        <option value="Divorcé(e)">Divorcé(e)</option>
                                        <option value="Veuf(ve)">Veuf(ve)</option>
                                    </select>
                                    <div class="invalid-feedback" id="etatCivil-error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Qualité</label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="qualite" id="qualite-none" value="None" checked>
                                            <label class="form-check-label" for="qualite-none">None</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="qualite" id="qualite-nr" value="NR">
                                            <label class="form-check-label" for="qualite-nr">NR</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="qualite" id="qualite-r" value="R">
                                            <label class="form-check-label" for="qualite-r">R</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Profession" class="form-label">Profession <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="Profession" name="Profession" required>
                                    <div class="invalid-feedback" id="Profession-error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="Nationalite" class="form-label">Nationalité <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="Nationalite" name="Nationalite" required>
                                    <div class="invalid-feedback" id="Nationalite-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="paysResidance" class="form-label">Pays de Résidence <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="paysResidance" name="paysResidance" required>
                                    <div class="invalid-feedback" id="paysResidance-error"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tlf" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                    <input type="tel"
                                        class="form-control"
                                        id="tlf"
                                        name="tlf"
                                        inputmode="numeric"
                                        pattern="[0-9]{8,15}"
                                        maxlength="15"
                                        required
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        <small class="text-danger" id="tlf-error" style="display:none;"></small>

                                    <div class="invalid-feedback" id="tlf-error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="adresse" class="form-label">Adresse <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="adresse" name="adresse" rows="2" required></textarea>
                            <div class="invalid-feedback" id="adresse-error"></div>
                        </div>
                    </div>

                    <!-- Informations Complémentaires -->
                    <div class="form-section">
                        <h4><i class="fas fa-clipboard-list me-2"></i>Informations Complémentaires</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="accompagne" class="form-label">Accompagné de</label>
                                    <input type="text" class="form-control" id="accompagne" name="accompagne">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="destination" class="form-label">Destination <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="destination" name="destination" required>
                                    <div class="invalid-feedback" id="destination-error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="RefDeclarationDouaniere" class="form-label">Réf. Déclaration Douanière</label>
                                    <input type="text" class="form-control" id="RefDeclarationDouaniere" name="RefDeclarationDouaniere">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dateEmmissionDeclar" class="form-label">Date d'Émission Déclaration</label>
                                    <input type="date" class="form-control" id="dateEmmissionDeclar" name="dateEmmissionDeclar">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="deviseDeclar" class="form-label">Devise Déclarée</label>
                                    <input type="text" class="form-control" id="deviseDeclar" name="deviseDeclar">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="montantDeclarationDouan" class="form-label">Montant Déclaration Douanière</label>
                                    <input type="text" step="0.01" class="form-control" id="montantDeclarationDouan" name="montantDeclarationDouan"
                                    required inputmode="decimal"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">      
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="montantUtiliseDeclaration" class="form-label">Montant Utilisé Déclaration</label>
                                    <input type="text" step="0.01" class="form-control" id="montantUtiliseDeclaration" name="montantUtiliseDeclaration"
                                    required inputmode="decimal"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                                </div>
                            </div>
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
    const hiddenMontantTnd = document.getElementById('hiddenMontantTnd');
    const montantTnd = document.getElementById('montantTnd');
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
    document.getElementById('achatForm').addEventListener('submit', handleSubmit);
    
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
    }   
    
    // Configuration de la validation en temps réel
    function setupRealTimeValidation() {
        // Liste des champs obligatoires avec leurs messages d'erreur
        const requiredFields = {
            'devise': 'La devise est obligatoire',
            'montantDevise': 'Le montant en devise est obligatoire',
            'modechange': 'Le mode de change est obligatoire',
            'TypeConv': 'Le type convention est obligatoire',
            'PaysOrigineDevise': 'Le pays origine devise est obligatoire',
            'codeBalancePaiement': 'Le code balance paiement est obligatoire',
            'libelle': 'Le libellé opération est obligatoire',
            'NomBeneficiare': 'Le nom bénéficiaire est obligatoire',
            'Prenomeneficiare': 'Le prénom bénéficiaire est obligatoire',
            'TypePieceIdentite': 'Le type pièce identité est obligatoire',
            'NumeroPiece': 'Le numéro pièce identité est obligatoire',
            'nationalitePieceIdentite': 'La nationalité pièce identité est obligatoire',
            'dateDelivrance': 'La date de délivrance est obligatoire',
            'dateValidite': 'La date de validité est obligatoire',
            'dateNaiss': 'La date de naissance est obligatoire',
            'etatCivil': 'L\'état civil est obligatoire',
            'Profession': 'La profession est obligatoire',
            'Nationalite': 'La nationalité est obligatoire',
            'paysResidance': 'Le pays de résidence est obligatoire',
            'tlf': 'Le téléphone est obligatoire',
            'adresse': 'L\'adresse est obligatoire',
            'destination': 'La destination est obligatoire',
           'RefDeclarationDouaniere': 'La référence déclaration douanière est obligatoire',
           'dateEmmissionDeclar': 'La date d\'émission déclaration est obligatoire',
           'deviseDeclar': 'La devise déclarée est obligatoire',
           'montantDeclarationDouan': 'Le montant déclaration douanière est obligatoire',
              'montantUtiliseDeclaration': 'Le montant utilisé déclaration est obligatoire'
            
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
        document.getElementById('tlf').addEventListener('blur', validateTelephone);
        document.getElementById('montantDevise').addEventListener('blur', validateAmount);
        document.getElementById('NumeroPiece').addEventListener('blur', validatePieceNumber);
        document.getElementById('dateNaiss').addEventListener('change', validateBirthDate);
        document.getElementById('dateDelivrance').addEventListener('change', validateDeliveryDate);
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
    function validateTelephone() {
    const input = document.getElementById('tlf');
    const number = input.value.trim();

    if (!number) {
        showFieldError(input, 'Le numéro de téléphone est obligatoire');
        return false;
    } else if (!/^\d{8,15}$/.test(number)) {
        showFieldError(input, 'Le numéro de téléphone doit contenir entre 8 et 13 chiffres');
        return false;
    } else {
        clearFieldError(input);
        return true;
    }
}

    
    function validatePieceNumber() {
        const type = document.getElementById('TypePieceIdentite').value;
        const number = this.value.trim();
        
        if (!number) {
            showFieldError(this, 'Le numéro pièce identité est obligatoire');
            return false;
        } else if (type === 'CIN' && !/^\d{8}$/.test(number)) {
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
            showFieldError(this, 'La date de délivrance est obligatoire');
            return false;
        }
        
        const deliveryDate = new Date(this.value);
        const today = new Date();
        
        if (deliveryDate > today) {
            showFieldError(this, 'La date de délivrance ne peut pas être dans le futur');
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
        const deliveryDate = new Date(document.getElementById('dateDelivrance').value);
        const today = new Date();
        
        if (validityDate < today) {
            showFieldError(this, 'Le document est expiré');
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
            'devise', 'montantDevise', 'modechange', 'TypeConv', 'PaysOrigineDevise',
            'codeBalancePaiement', 'libelle', 'NomBeneficiare', 'Prenomeneficiare',
            'TypePieceIdentite', 'NumeroPiece', 'nationalitePieceIdentite',
            'dateDelivrance', 'dateValidite', 'dateNaiss', 'etatCivil',
            'Profession', 'Nationalite', 'paysResidance', 'tlf', 'adresse', 'destination','RefDeclarationDouaniere','dateEmmissionDeclar','deviseDeclar','montantDeclarationDouan', 'montantUtiliseDeclaration'
        ];
        
        requiredFields.forEach(fieldName => {
            const field = document.getElementById(fieldName);
            if (field && !field.value.trim()) {
                const messages = {
                    'devise': 'La devise est obligatoire',
                    'montantDevise': 'Le montant en devise est obligatoire',
                    'modechange': 'Le mode de change est obligatoire',
                    'TypeConv': 'Le type convention est obligatoire',
                    'PaysOrigineDevise': 'Le pays origine devise est obligatoire',
                    'codeBalancePaiement': 'Le code balance paiement est obligatoire',
                    'libelle': 'Le libellé opération est obligatoire',
                    'NomBeneficiare': 'Le nom bénéficiaire est obligatoire',
                    'Prenomeneficiare': 'Le prénom bénéficiaire est obligatoire',
                    'TypePieceIdentite': 'Le type pièce identité est obligatoire',
                    'NumeroPiece': 'Le numéro pièce identité est obligatoire',
                    'nationalitePieceIdentite': 'La nationalité pièce identité est obligatoire',
                    'dateDelivrance': 'La date de délivrance est obligatoire',
                    'dateValidite': 'La date de validité est obligatoire',
                    'dateNaiss': 'La date de naissance est obligatoire',
                    'etatCivil': 'L\'état civil est obligatoire',
                    'Profession': 'La profession est obligatoire',
                    'Nationalite': 'La nationalité est obligatoire',
                    'paysResidance': 'Le pays de résidence est obligatoire',
                    'tlf': 'Le téléphone est obligatoire',
                    'adresse': 'L\'adresse est obligatoire',
                    'destination': 'La destination est obligatoire',
                    'RefDeclarationDouaniere': 'La référence déclaration douanière est obligatoire',
                    'dateEmmissionDeclar': 'La date d\'émission déclaration est obligatoire',
                    'deviseDeclar': 'La devise déclarée est obligatoire',
                    'montantDeclarationDouan': 'Le montant déclaration douanière est obligatoire',
                    'montantUtiliseDeclaration': 'Le montant utilisé déclaration est obligatoire'                                                                                    
                };
                
                showFieldError(field, messages[fieldName]);
                isFormValid = false;
            }
        });
        
        // Validations spéciales
        if (!validateAmount.call(montantDevise)) isFormValid = false;
        if (!validateTelephone.call(document.getElementById('tlf'))) isFormValid = false;
        if (!validatePieceNumber.call(document.getElementById('NumeroPiece'))) isFormValid = false;
        if (!validateBirthDate.call(document.getElementById('dateNaiss'))) isFormValid = false;
        if (!validateDeliveryDate.call(document.getElementById('dateDelivrance'))) isFormValid = false;
        if (!validateValidityDate.call(document.getElementById('dateValidite'))) isFormValid = false;
        
        // Vérifier le cours de change
        if (!coursDeChange.value || parseFloat(coursDeChange.value) <= 0) {
            showFieldError(coursDeChange, 'Le cours de change est obligatoire');
            isFormValid = false;
        }
        
        if (isFormValid) {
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
