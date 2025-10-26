Date operation :{{ $transaction->created_at->format('Y-m-d H:i:s') }}                                      reference operation : {{ $transaction->id }}

                                                                Vente BBE Alloc Tourist Espace TND

            Agnece:Box Aeroport

            N° Caisse:{{ $transaction->caisse }}

            N° Compte:{{ $transaction->compteCaisseDevise }}

            Categorie: 10001/Cash

            Client: {{ $transaction->nom }} {{ $transaction->prenom }}

            DEVISE: {{ $transaction->devise }}

            Montant(en chiffres): {{ number_format($transaction->montantDevise, 2) }}

            Montant(en lettres):{{ $transaction->libelle }}

            cours de change: {{ number_format($transaction->coursDeChange, 4) }}

            contre valeur: {{ number_format($transaction->montantTnd, 3) }} TND

            libelle operation:{{ $transaction->libelle }}




   Signature Client(s):                                                         Nom du caissier :MAHDITH

                                                                                Signature caissier:
