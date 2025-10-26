<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionVente extends Model
{
    use HasFactory;

    protected $table = 'transactions_vente';

    protected $fillable = [
        'codeTransaction',
        'caisse',
        'nom',
        'prenom',
        'devise',
        'montantDevise',
        'compteCaisseDevise',
        'modechange',
        'coursDeChange',
        'montantTndSimulation',
        'montantTnd',
        'deviseLocal',
        'PaysOrigineDevise',
        'compteCaisseTND',
        'matriculePersonnelBmtn',
        'cin',
        'naturePid1',
        'numeroCin',
        'dateDelivrance1',
        'pass',
        'naturePid2',
        'numeroPasseport',
        'dateDelivrance2',
        'dateValidite',
        'datenaissance',
        'Nationalite',
        'paysdestdev',
        'adresse',
        'originesDesFonds',
        'motif',
        'coupure1',
        'nombreDeCoupure1',
        'codeBalancePaiement',
        'destination',
        'codeDestination',
        'libelle',
    ];

    protected $casts = [
        'dateDelivrance1' => 'date',
        'dateDelivrance2' => 'date',
        'dateValidite' => 'date',
        'datenaissance' => 'date',
        'montantDevise' => 'decimal:3',
        'coursDeChange' => 'decimal:4',
        'montantTnd' => 'decimal:3',
        'montantTndSimulation' => 'decimal:3',
        'cin' => 'boolean',
        'pass' => 'boolean',
    ];
}
