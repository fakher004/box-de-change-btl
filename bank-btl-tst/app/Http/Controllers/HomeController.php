<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionAchat;
use App\Models\TransactionVente;
use Carbon\Carbon; // Pour la manipulation des dates
use Illuminate\Support\Facades\DB; // Pour les transactions de base de données

/**
 * Contrôleur pour la page d'accueil (Dashboard).
 * Gère l'affichage des statistiques et des transactions récentes.
 */
class HomeController extends Controller
{
    /**
     * Affiche le dashboard avec les statistiques et les transactions récentes.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // 1. Statistiques de base
        $totalAchats = TransactionAchat::count(); // Compte le nombre total de transactions d'achat
        $totalVentes = TransactionVente::count(); // Compte le nombre total de transactions de vente
        
        // 2. Transactions de cette semaine
        // Utilise Carbon pour obtenir le début et la fin de la semaine actuelle
                        // Achats de cette semaine (du lundi au dimanche)
                $achatsSemaine = TransactionAchat::whereBetween('created_at', [
                    Carbon::now()->startOfWeek(), 
                    Carbon::now()->endOfWeek()
                ])->count();

                // Ventes de cette semaine (du lundi au dimanche)
                $ventesSemaine = TransactionVente::whereBetween('created_at', [
                    Carbon::now()->startOfWeek(), 
                    Carbon::now()->endOfWeek()
                ])->count();
        $achatsAujourdhui = TransactionAchat::whereDate('created_at', Carbon::today())->count(); // Achats créés aujourd'hui
        $ventesAujourdhui = TransactionVente::whereDate('created_at', Carbon::today())->count(); // Ventes créées aujourd'hui
        
        // 3. Volume total ce mois-ci
        $volumeAchatsMois = TransactionAchat::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('montantTnd'); // Somme des montants TND des achats ce mois
            
        $volumeVentesMois = TransactionVente::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('montantTnd'); // Somme des montants TND des ventes ce mois
            
        $volumeTotal = $volumeAchatsMois + $volumeVentesMois; // Volume total combiné
        
        // 4. Devises actives (nombre de devises distinctes utilisées)
        $devisesAchats = TransactionAchat::distinct('devise')->count('devise');
        $devisesVentes = TransactionVente::distinct('devise')->count('devise');
        $devisesActives = max($devisesAchats, $devisesVentes); // Prend le maximum pour éviter les doublons si une devise est dans les deux
        
        // 5. Transactions récentes (les 5 dernières de chaque type)
        $recentAchats = TransactionAchat::orderBy('created_at', 'desc')->take(5)->get();
        $recentVentes = TransactionVente::orderBy('created_at', 'desc')->take(5)->get();
        
        // 6. Statistiques par devise (volume et nombre de transactions par devise)
        $devisesStatsAchats = TransactionAchat::select('devise')
            ->selectRaw('COUNT(*) as count, SUM(montantTnd) as volume')
            ->groupBy('devise')
            ->get()
            ->keyBy('devise'); // Regroupe par devise et indexe par le nom de la devise
            
        $devisesStatsVentes = TransactionVente::select('devise')
            ->selectRaw('COUNT(*) as count, SUM(montantTnd) as volume')
            ->groupBy('devise')
            ->get()
            ->keyBy('devise');
        
        // Fusionne les statistiques d'achat et de vente par devise
        $devisesStats = [];
        foreach($devisesStatsAchats as $devise => $stats) {
            $devisesStats[$devise] = [
                'count' => $stats->count,
                'volume' => $stats->volume
            ];
        }
        
        foreach($devisesStatsVentes as $devise => $stats) {
            if(isset($devisesStats[$devise])) {
                // Si la devise existe déjà, ajoute les statistiques de vente
                $devisesStats[$devise]['count'] += $stats->count;
                $devisesStats[$devise]['volume'] += $stats->volume;
            } else {
                // Sinon, ajoute la nouvelle devise
                $devisesStats[$devise] = [
                    'count' => $stats->count,
                    'volume' => $stats->volume
                ];
            }
        }

        // 7. Dernière mise à jour pour le dashboard
        // Trouve la transaction la plus récente parmi les achats et les ventes
        $lastTransaction = collect([
            TransactionAchat::latest()->first(),
            TransactionVente::latest()->first()
        ])->filter()->sortByDesc('created_at')->first();
        
        // Définit la date de dernière mise à jour, ou l'heure actuelle si aucune transaction
        $lastUpdateTime = $lastTransaction ? $lastTransaction->created_at : now();

        // Retourne la vue 'home' en passant toutes les données calculées
        return view('home', compact(
            'totalAchats', 
            'totalVentes', 
            'achatsAujourdhui', 
            'ventesAujourdhui',
            'volumeTotal',
            'devisesActives',
            'recentAchats',
            'recentVentes',
            'devisesStats',
            'lastUpdateTime' // Passe la variable à la vue
        ));
    }
}
