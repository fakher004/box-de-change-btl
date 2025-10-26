<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionVente;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VenteController extends Controller
{
    public function form()
    {
        return view('vente.form');
    }

    public function store(Request $request)
    {
        // Validation des données
        $validatedData = $request->validate([
            'codeTransaction' => 'required|string',
            'caisse' => 'required|string',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'devise' => 'required|string',
            'montantDevise' => 'required|numeric|min:0',
            'compteCaisseDevise' => 'required|string',
            'modechange' => 'required|string',
            'coursDeChange' => 'required|numeric|min:0',
            'montantTndSimulation' => 'required|numeric|min:0',
            'montantTnd' => 'required|numeric|min:0',
            'deviseLocal' => 'required|string',
            'PaysOrigineDevise' => 'required|string',
            'compteCaisseTND' => 'nullable|string',
            'matriculePersonnelBmtn' => 'required|string',
            'cin' => 'nullable|boolean',
            'naturePid1' => 'required|string',
            'numeroCin' => 'required|string',
            'dateDelivrance1' => 'required|date',
            'pass' => 'nullable|boolean',
            'naturePid2' => 'required|string',
            'numeroPasseport' => 'required|string',
            'dateDelivrance2' => 'required|date',
            'dateValidite' => 'required|date',
            'datenaissance' => 'required|date',
            'Nationalite' => 'required|string',
            'paysdestdev' => 'required|string',
            'adresse' => 'required|string',
            'originesDesFonds' => 'required|string',
            'motif' => 'required|string',
            'coupure1' => 'required|string',
            'nombreDeCoupure1' => 'required|string',
            'codeBalancePaiement' => 'required|string',
            'destination' => 'required|string',
            'codeDestination' => 'required|string',
            'libelle' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $transaction = TransactionVente::create($validatedData);

            // Générer le fichier texte (reçu)
           

            // Générer le fichier OFS dans public/MSG_OFS/vente
            $nomDuFichier = $this->appendToDailyOFSFile($transaction);


            DB::commit();

            return redirect()->route('home')->with([
                'success' => 'Transaction de vente enregistrée avec succès!',
                'ofs_file_vente' => $nomDuFichier,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage())->withInput();
        }
     }
                                
    private function appendToDailyOFSFile($transaction)
    {
        $folder = public_path('MSG_OFS/vente');
        if (!file_exists($folder)) {
            mkdir($folder, 0755, true);
        }
    
        $filename = 'ofs_vente_' . date('Ymd') . '.txt';
    
        $ofsMessage = "FUNDS.TRANSFER,INTERF/I/PROCESS//,USER/MDP/TN0020001///,/," .
            "TRANSACTION.TYPE=VEN1," .
            "DEBIT.CURRENCY=" . $transaction->devise . "," .
            "DEBIT.ACCT.NO=" . $transaction->compteCaisseDevise . "," .
            "CREDIT.ACCT.NO=" . $transaction->compteCaisseTND . "," .
            "CREDIT.CURRENCY=" . $transaction->deviseLocal . "," .
            "DEBIT.AMOUNT=" . $transaction->montantDevise . "," .
            "COMMISSION.CODE=WAIVE," .
            "CHARGE.CODE=WAIVE," .
            "ORDERING.BANK=5464930000011532," .
            "ATM.AUTH.CODE=" . $transaction->codeTransaction . "," .
            "PAYMENT.DETAILS=" . now()->format('dmY') . "-" . $transaction->codeTransaction . "-VENTE," .
            "PROFIT.CENTRE.DEPT=1" . PHP_EOL;
    
        file_put_contents($folder . '/' . $filename, $ofsMessage, FILE_APPEND | LOCK_EX);
    
        return $filename;
    }
    
    
}
  