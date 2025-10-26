<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionAchat extends Model
{
    use HasFactory;

    protected $table = 'transactions_achat';

    protected $fillable = [
        'codeTransaction',
        'caisse',
        'devise',
        'montantDevise',
        'coursDeChange',
        'compteCaisseDevise',
        'montantTnd',
        'modechange',
        'deviseLocal',
        'compteCaisseTND',
        'TypeConv',
        'PaysOrigineDevise',
        'codeBalancePaiement',
        'libelle',
        'NomBeneficiare',
        'Prenomeneficiare',
        'TypePieceIdentite',
        'nationalitePieceIdentite',
        'NumeroPiece',
        'dateDelivrance',
        'dateValidite',
        'dateNaiss',
        'sexe',
        'etatCivil',
        'qualite',
        'Profession',
        'Nationalite',
        'paysResidance',
        'adresse',
        'tlf',
        'accompagne',
        'destination',
        'RefDeclarationDouaniere',
        'dateEmmissionDeclar',
        'deviseDeclar',
        'montantDeclarationDouan',
        'montantUtiliseDeclaration',
    ];

    protected $casts = [
        'dateDelivrance' => 'date',
        'dateValidite' => 'date',
        'dateNaiss' => 'date',
        'dateEmmissionDeclar' => 'date',
        'montantDevise' => 'decimal:3',
        'coursDeChange' => 'decimal:4',
        'montantTnd' => 'decimal:3',
        'montantDeclarationDouan' => 'decimal:3',
        'montantUtiliseDeclaration' => 'decimal:3',
    ];
}
