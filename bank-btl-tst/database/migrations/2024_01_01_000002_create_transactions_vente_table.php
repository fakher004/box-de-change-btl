<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration pour créer la table 'transactions_vente'.
 * Cette table stocke les informations relatives aux transactions de vente de devises.
 */
return new class extends Migration
{
    /**
     * Exécute les migrations.
     * Crée la table 'transactions_vente' avec les colonnes spécifiées.
     */
    public function up(): void
    {
        Schema::create('transactions_vente', function (Blueprint $table) {
            $table->id(); // Colonne ID auto-incrémentée (clé primaire)
            $table->string('codeTransaction'); // Code unique de la transaction
            $table->string('caisse'); // Caisse concernée
            $table->string('nom'); // Nom du client
            $table->string('prenom'); // Prénom du client
            $table->string('devise'); // Devise de la transaction
            $table->decimal('montantDevise', 15, 3); // Montant en devise étrangère
            $table->string('compteCaisseDevise'); // Compte de caisse en devise
            $table->string('modechange'); // Mode de change
            $table->decimal('coursDeChange', 15, 4); // Cours de change appliqué
            $table->decimal('montantTndSimulation', 15, 3); // Montant TND simulé
            $table->decimal('montantTnd', 15, 3); // Montant TND réel
            $table->string('deviseLocal'); // Devise locale (normalement TND)
            $table->string('PaysOrigineDevise'); // Pays d'origine de la devise
            $table->string('compteCaisseTND')->nullable(); // Compte de caisse en TND (peut être nul)
            $table->string('matriculePersonnelBmtn'); // Matricule du personnel BMTN
            $table->boolean('cin')->nullable(); // Indique si une CIN est utilisée (booléen)
            $table->string('naturePid1'); // Nature de la pièce d'identité 1 (CIN)
            $table->string('numeroCin'); // Numéro de la CIN
            $table->date('dateDelivrance1'); // Date de délivrance de la CIN
            $table->boolean('pass')->nullable(); // Indique si un passeport est utilisé (booléen)
            $table->string('naturePid2'); // Nature de la pièce d'identité 2 (Passeport)
            $table->string('numeroPasseport'); // Numéro du passeport
            $table->date('dateDelivrance2'); // Date de délivrance du passeport
            $table->date('dateValidite'); // Date de validité du passeport
            $table->date('datenaissance'); // Date de naissance du client
            $table->string('Nationalite'); // Nationalité du client
            $table->string('paysdestdev'); // Pays de destination de la devise
            $table->string('adresse'); // Adresse du client
            $table->string('originesDesFonds'); // Origines des fonds
            $table->string('motif'); // Motif de la transaction
            $table->string('coupure1'); // Type de coupure (billet)
            $table->string('nombreDeCoupure1'); // Nombre de coupures
            $table->string('codeBalancePaiement'); // Code de la balance des paiements
            $table->string('destination'); // Destination
            $table->string('codeDestination'); // Code pays de destination
            $table->string('libelle'); // Libellé de l'opération

            $table->timestamps(); // Colonnes `created_at` et `updated_at`
        });
    }

    /**
     * Annule les migrations.
     * Supprime la table 'transactions_vente' si elle existe.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions_vente');
    }
};
