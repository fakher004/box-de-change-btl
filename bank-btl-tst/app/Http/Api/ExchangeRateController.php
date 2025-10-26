<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;

class ExchangeRateController extends Controller
{
    private $exchangeRateService;
    
    public function __construct(ExchangeRateService $exchangeRateService)
    {
        $this->exchangeRateService = $exchangeRateService;
    }
    
    public function getRates()
    {
        try {
            $rates = $this->exchangeRateService->getExchangeRates();
            $currencies = $this->exchangeRateService->getSupportedCurrencies();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'rates' => $rates,
                    'currencies' => $currencies,
                    'base_currency' => 'TND',
                    'last_updated' => now()->toISOString()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des taux de change',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getRate(Request $request)
    {
        $request->validate([
            'from' => 'required|string|size:3',
            'to' => 'string|size:3',
            'amount' => 'numeric|min:0'
        ]);
        
        try {
            $from = strtoupper($request->from);
            $to = strtoupper($request->to ?? 'TND');
            $amount = $request->amount ?? 1;
            
            $rate = $this->exchangeRateService->getRate($from, $to);
            $convertedAmount = $amount * $rate;
            
            return response()->json([
                'success' => true,
                'data' => [
                    'from' => $from,
                    'to' => $to,
                    'rate' => round($rate, 4),
                    'amount' => $amount,
                    'converted_amount' => round($convertedAmount, 3),
                    'timestamp' => now()->toISOString()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du calcul du taux de change',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
