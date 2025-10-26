    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
            .ligne { margin-bottom: 10px; }
            .left-block {
                text-align: left;
                margin-top: 40px;
            }
            .center-title {
                text-align: center;
                font-weight: bold;
                margin: 20px 0;
            }
            .ad {
            
                text-align: right;
                margin-top: 10px;
                    }
        </style>
    </head>
    <body>

    <p class="ligne">Date opération : {{ $transaction->created_at->format('Y-m-d H:i:s') }}</p>
    <p class="ad">Référence opération : {{ $transaction->id }}</p>

    <h3 class="center-title">Vente BBE Alloc Tourist Espace TND</h3>

    <p class="ligne">Agence : Box Aeroport</p>
    <p class="ligne">N° Caisse : {{ $transaction->caisse }}</p>
    <p class="ligne">N° Compte : {{ $transaction->compteCaisseDevise }}</p>
    <p class="ligne">Catégorie : 10001/Cash</p>

    <p class="ligne">Client : {{ $transaction->nom }} {{ $transaction->prenom }}</p>
    <p class="ligne">Devise : {{ $transaction->devise }}</p>
    <p class="ligne">Montant (en chiffres) : {{ number_format($transaction->montantDevise, 2) }}</p>
    <p class="ligne">Montant (en lettres) : {{ $transaction->libelle }}</p>
    <p class="ligne">Cours de change : {{ number_format($transaction->coursDeChange, 4) }}</p>
    <p class="ligne">Contre valeur : {{ number_format($transaction->montantTnd, 3) }} TND</p>
    <p class="ligne">Libellé opération : {{ $transaction->libelle }}</p>

    <!-- Bloc aligné à gauche -->
    <div class="left-block">
        <p>Signature Client(s): <br> __________________________</p>
        <p class="ad">Nom du caissier : MAHDITH</p>
        <p class="ad">Signature caissier: <br> __________________________</p>
    </div>

    </body>
    </html>
