===============================================================================
                              BTL CHANGE
                    BANQUE DE TUNISIE ET DES EMIRATS
                         REÇU DE TRANSACTION D'ACHAT
===============================================================================

Date operation :{{ $transaction->created_at->format('Y-m-d H:i:s') }}                    reference operation : {{ $transaction->id }}
Transaction ID: #{{ $transaction->id }}
Code Transaction: {{ $transaction->codeTransaction }}
Caisse: {{ $transaction->caisse }}

===============================================================================
                           INFORMATIONS DE CHANGE
===============================================================================

                        Achat BBE Alloc Tourist Espace TND

Agence: Box Aeroport

N° Caisse: {{ $transaction->caisse }}

N° Compte: {{ $transaction->compteCaisseDevise }}

Catégorie: 10001/Cash

Client: {{ $transaction->NomBeneficiare }} {{ $transaction->Prenomeneficiare }}

Devise                    : {{ $transaction->devise }}
Montant(en chiffres)      : {{ number_format($transaction->montantDevise, 2) }}
Montant(en lettres)       : {{ $transaction->libelle }}
Cours de Change           : {{ number_format($transaction->coursDeChange, 4) }}
Contre valeur             : {{ number_format($transaction->montantTnd, 3) }} TND
Libellé Opération        : {{ $transaction->libelle }}

Compte Caisse Devise      : {{ $transaction->compteCaisseDevise }}
Compte Caisse TND         : {{ $transaction->compteCaisseTND }}

===============================================================================
                          DÉTAILS BÉNÉFICIAIRE
===============================================================================

Nom                       : {{ $transaction->NomBeneficiare }}
Prénom                    : {{ $transaction->Prenomeneficiare }}
Date de Naissance         : {{ \Carbon\Carbon::parse($transaction->dateNaiss)->format('d/m/Y') }}
Sexe                      : {{ $transaction->sexe }}
État Civil               : {{ $transaction->etatCivil }}
Nationalité              : {{ $transaction->Nationalite }}
Profession               : {{ $transaction->Profession }}

Pièce d'Identité         : {{ $transaction->TypePieceIdentite }}
Numéro                   : {{ $transaction->NumeroPiece }}
Nationalité Pièce        : {{ $transaction->nationalitePieceIdentite }}
Date de Délivrance       : {{ \Carbon\Carbon::parse($transaction->dateDelivrance)->format('d/m/Y') }}
Date de Validité         : {{ \Carbon\Carbon::parse($transaction->dateValidite)->format('d/m/Y') }}

Pays de Résidence        : {{ $transaction->paysResidance }}
Adresse                  : {{ $transaction->adresse }}
Téléphone                : {{ $transaction->tlf }}
Qualité                  : {{ $transaction->qualite }}

===============================================================================
                      INFORMATIONS COMPLÉMENTAIRES
===============================================================================

Type Convention          : {{ $transaction->TypeConv }}
Pays Origine Devise      : {{ $transaction->PaysOrigineDevise }}
Code Balance Paiement    : {{ $transaction->codeBalancePaiement }}
Destination              : {{ $transaction->destination }}

@if($transaction->accompagne)
Accompagné de            : {{ $transaction->accompagne }}
@endif

@if($transaction->RefDeclarationDouaniere)
Réf. Déclaration Douanière : {{ $transaction->RefDeclarationDouaniere }}
@endif

@if($transaction->dateEmmissionDeclar)
Date Émission Déclaration  : {{ \Carbon\Carbon::parse($transaction->dateEmmissionDeclar)->format('d/m/Y') }}
@endif

@if($transaction->deviseDeclar)
Devise Déclarée            : {{ $transaction->deviseDeclar }}
@endif

@if($transaction->montantDeclarationDouan)
Montant Déclaration        : {{ number_format($transaction->montantDeclarationDouan, 2) }}
@endif

@if($transaction->montantUtiliseDeclaration)
Montant Utilisé            : {{ number_format($transaction->montantUtiliseDeclaration, 2) }}
@endif

===============================================================================
                              SIGNATURES
===============================================================================

Signature Client(s):                    Nom du caissier :MAHDITH

                                        Signature caissier:
_____________________                  _____________________
Date: {{ date('d/m/Y') }}                        Date: {{ date('d/m/Y') }}


===============================================================================
                            MENTIONS LÉGALES
===============================================================================

Ce reçu fait foi de la transaction effectuée.
Conservez ce document pour vos archives.
Pour toute réclamation, contactez BTL Change dans les 48h.

Merci de votre confiance.

===============================================================================
                    BTL CHANGE - Votre partenaire de confiance
===============================================================================
