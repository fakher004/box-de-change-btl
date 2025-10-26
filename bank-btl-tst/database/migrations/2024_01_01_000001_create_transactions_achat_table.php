<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration pour créer la table 'transactions_achat'.
 * Cette table stocke les informations relatives aux transactions d'achat de devises.
 */
return new class extends Migration
{
    /**
     * Exécute les migrations.
     * Crée la table 'transactions_achat' avec les colonnes spécifiées.
     */
    public function up(): void
    {
        Schema::create('transactions_achat', function (Blueprint $table) {
            $table->id(); // Colonne ID auto-incrémentée (clé primaire)
            $table->string('codeTransaction'); // Code unique de la transaction
            $table->string('caisse'); // Caisse concernée par la transaction
            $table->string('devise'); // Devise de la transaction (ex: USD, EUR)
            $table->decimal('montantDevise', 15, 3); // Montant en devise étrangère (précision 15 chiffres, 3 décimales)
            $table->decimal('coursDeChange', 15, 4); // Cours de change appliqué (précision 15 chiffres, 4 décimales)
            $table->string('compteCaisseDevise'); // Compte de caisse en devise
            $table->decimal('montantTnd', 15, 3); // Montant équivalent en TND
            $table->string('modechange'); // Mode de change (ex: normal, préférentiel)
            $table->string('deviseLocal'); // Devise locale (normalement TND)
            $table->string('compteCaisseTND')->nullable(); // Compte de caisse en TND (peut être nul)
            $table->string('TypeConv'); // Type de convention
            $table->string('PaysOrigineDevise'); // Pays d'origine de la devise
            $table->string('codeBalancePaiement'); // Code de la balance des paiements
            $table->string('libelle'); // Libellé de l'opération
            
            // Détails Bénéficiaire
            $table->string('NomBeneficiare'); // Nom du bénéficiaire
            $table->string('Prenomeneficiare'); // Prénom du bénéficiaire
            $table->string('TypePieceIdentite'); // Type de pièce d'identité (ex: CIN, Passeport)
            $table->string('nationalitePieceIdentite'); // Nationalité indiquée sur la pièce d'identité
            $table->string('NumeroPiece'); // Numéro de la pièce d'identité
            $table->date('dateDelivrance'); // Date de délivrance de la pièce d'identité
            $table->date('dateValidite'); // Date de validité de la pièce d'identité
            $table->date('dateNaiss'); // Date de naissance du bénéficiaire
            $table->enum('sexe', ['None', 'F', 'M']); // Sexe (Non spécifié, Féminin, Masculin)
            $table->string('etatCivil'); // État civil
            $table->enum('qualite', ['None', 'NR', 'R']); // Qualité (Non-résident, Résident)
            $table->string('Profession'); // Profession
            $table->string('Nationalite'); // Nationalité du bénéficiaire
            $table->string('paysResidance'); // Pays de résidence
            $table->string('adresse'); // Adresse complète
            $table->string('tlf'); // Numéro de téléphone
            
            // Informations Complémentaires
            $table->string('accompagne')->nullable(); // Personnes accompagnantes (peut être nul)
            $table->string('destination'); // Destination
            $table->string('RefDeclarationDouaniere')->nullable(); // Référence de la déclaration douanière (peut être nul)
            $table->date('dateEmmissionDeclar')->nullable(); // Date d'émission de la déclaration (peut être nul)
            $table->string('deviseDeclar')->nullable(); // Devise déclarée (peut être nul)
            $table->decimal('montantDeclarationDouan', 15, 3)->nullable(); // Montant déclaré en douane (peut être nul)
            $table->decimal('montantUtiliseDeclaration', 15, 3)->nullable(); // Montant utilisé de la déclaration (peut être nul)

            $table->timestamps(); // Colonnes `created_at` et `updated_at`
        });
    }

    /**
     * Annule les migrations.
     * Supprime la table 'transactions_achat' si elle existe.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions_achat');
    }
};
