<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionAchat;
use App\Models\TransactionVente;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function list()
    {
        $achats = TransactionAchat::orderBy('created_at', 'desc')->get();
        $ventes = TransactionVente::orderBy('created_at', 'desc')->get();

        return view('transactions.list', compact('achats', 'ventes'));
    }

    public function generatePDF($type, $id)
    {
        if ($type === 'achat') {
            $transaction = TransactionAchat::findOrFail($id);
            $view = 'transactions.pdf.achat';
            $filename = 'transaction_achat_' . $id . '.pdf';
        } else {
            $transaction = TransactionVente::findOrFail($id);
            $view = 'transactions.pdf.vente';
            $filename = 'transaction_vente_' . $id . '.pdf';
        }

        $pdf = Pdf::loadView($view, compact('transaction'));
        
        return $pdf->download($filename);
    }


    




}
