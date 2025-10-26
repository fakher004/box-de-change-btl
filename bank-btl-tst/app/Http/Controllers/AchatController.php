<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionAchat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;     
class AchatController extends Controller
{
    public function form()
    {
        return view('achat.form');
    }

    public function store(Request $request)
    {
        // Validation des données
        
        $validatedData = $request->validate([
            'codeTransaction' => 'required|string',
            'caisse' => 'required|string',
            'devise' => 'required|string',
            'montantDevise' => 'required|numeric|min:0',
            'coursDeChange' => 'required|numeric|min:0',
            'compteCaisseDevise' => 'required|string',
            'montantTnd' => 'required|numeric|min:0',
            'modechange' => 'required|string',
            'deviseLocal' => 'required|string',
            'compteCaisseTND' => 'nullable|string',
            'TypeConv' => 'required|string',
            'PaysOrigineDevise' => 'required|string',
            'codeBalancePaiement' => 'required|string',
            'libelle' => 'required|string',
            
            // Détails Bénéficiaire
            'NomBeneficiare' => 'required|string|max:255',
            'Prenomeneficiare' => 'required|string|max:255',
            'TypePieceIdentite' => 'required|string',
            'nationalitePieceIdentite' => 'required|string',
            'NumeroPiece' => 'required|string',
            'dateDelivrance' => 'required|date',
            'dateValidite' => 'required|date',
            'dateNaiss' => 'required|date',
            'sexe' => 'required|in:None,F,M',
            'etatCivil' => 'required|string',
            'qualite' => 'required|in:None,NR,R',
            'Profession' => 'required|string',
            'Nationalite' => 'required|string',
            'paysResidance' => 'required|string',
            'adresse' => 'required|string',
            'tlf' => 'required|string',
            
            // Informations Complémentaires
            'accompagne' => 'nullable|string',
            'destination' => 'required|string',
            'RefDeclarationDouaniere' => 'nullable|string',
            'dateEmmissionDeclar' => 'nullable|date',
            'deviseDeclar' => 'nullable|string',
            'montantDeclarationDouan' => 'nullable|numeric',
            'montantUtiliseDeclaration' => 'nullable|numeric',
        ]);

        try {
            DB::beginTransaction();

            $transaction = TransactionAchat::create($validatedData);

            // Append au fichier OFS du jour
            $nomDuFichier = $this->appendToDailyOFSFile($transaction);

            DB::commit();

            return redirect()->route('home')->with([
                'success' => 'Transaction d\'achat enregistrée avec succès !',
                'ofs_file_achat' => $nomDuFichier,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur : ' . $e->getMessage())->withInput();
        }
    
    }
    private function appendToDailyOFSFile($transaction)
    {
        $folder = public_path('MSG_OFS/achat');
        if (!file_exists($folder)) {
            mkdir($folder, 0755, true);
        }

        $date = now()->format('Ymd');
        $filename = "achat_ofs_{$date}.txt";
        $filePath = $folder . '/' . $filename;

        $ofsMessage = "FUNDS.TRANSFER,INTERF/I/PROCESS//,USER/MDP/TN0020001///,/," .
            "TRANSACTION.TYPE=ACI8," .
            "DEBIT.CURRENCY=" . $transaction->devise . "," .
            "DEBIT.ACCT.NO=" . $transaction->compteCaisseDevise . "," .
            "CREDIT.ACCT.NO=" . $transaction->compteCaisseTND . "," .
            "CREDIT.CURRENCY=" . $transaction->deviseLocal . "," .
            "DEBIT.AMOUNT=" . $transaction->montantDevise . "," .
            "COMMISSION.CODE=WAIVE," .
            "CHARGE.CODE=WAIVE," .
            "ORDERING.BANK=5464930000011532," .
            "ATM.AUTH.CODE=" . $transaction->codeTransaction . "," .
            "PAYMENT.DETAILS=" . now()->format('dmY') . "-" . $transaction->codeTransaction . "-ACHAT," .
            "PROFIT.CENTRE.DEPT=1";

        file_put_contents($filePath, $ofsMessage . "\n", FILE_APPEND);

        return $filename;
    }




}


