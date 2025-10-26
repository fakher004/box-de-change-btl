<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ExchangeRateService
{
    // API publique pour le moment (plus tard remplacer par OFS via serveur local)
    private $apiUrl = 'https://api.exchangerate-api.com/v4/latest/TND';
    
    // Pour plus tard : API OFS via serveur local
    // private $ofsApiUrl = 'http://localhost:8080/api/ofs/exchange-rates';
    
    public function getExchangeRates()
    {
        try {
            // Cache les taux pour 30 minutes
            return Cache::remember('exchange_rates', 1800, function () {
                return $this->fetchFromAPI();
            });
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des taux de change: ' . $e->getMessage());
            return $this->getFallbackRates();
        }
    }
    
    private function fetchFromAPI()
    {
        // API actuelle (temporaire)
        $response = Http::timeout(10)->get($this->apiUrl);
        
        if ($response->successful()) {
            $data = $response->json();
            return $data['rates'] ?? [];
        }
        
        throw new \Exception('API non disponible');
    }
    
    // Méthode pour plus tard avec l'API OFS
    private function fetchFromOFS()
    {
        // Cette méthode sera utilisée plus tard
        // $response = Http::timeout(10)->get($this->ofsApiUrl, [
        //     'headers' => [
        //         'Authorization' => 'Bearer ' . config('services.ofs.token'),
        //         'Content-Type' => 'application/json'
        //     ]
        // ]); 
        
        // return $response->json();
    }
    
    public function getRate($fromCurrency, $toCurrency = 'TND')
    {
        $rates = $this->getExchangeRates();
        
        if ($fromCurrency === 'TND') {
            return $rates[$toCurrency] ?? 1;
        }
        
        if ($toCurrency === 'TND') {
            return 1 / ($rates[$fromCurrency] ?? 1);
        }
        
        // Conversion entre deux devises étrangères
        $fromRate = $rates[$fromCurrency] ?? 1;
        $toRate = $rates[$toCurrency] ?? 1;
        
        return $toRate / $fromRate;
    }
    
    private function getFallbackRates()
    {
        // Taux de secours en cas d'échec de l'API
        return [
            'USD' => 0.32,
            'EUR' => 0.30,
            'GBP' => 0.26,
            'SAR' => 1.20,
            'AED' => 1.18,
            'CAD' => 0.43,
            'CHF' => 0.29,
            'JPY' => 48.50,
            'SEK' => 3.45,
            'NOK' => 3.52,
            'DKK' => 2.24,
            'QAR' => 1.17
        ];
    }
    
    public function getSupportedCurrencies()
    {
        return [
            'USD' => 'Dollar Américain',
            'EUR' => 'Euro',
            'GBP' => 'Livre Sterling',
            'SAR' => 'Riyal Saoudien',
            'AED' => 'Dirham des EAU',
            'CAD' => 'Dollar Canadien',
            'CHF' => 'Franc Suisse',
            'JPY' => 'Yen Japonais',
            'SEK' => 'Couronne Suédoise',
            'NOK' => 'Couronne Norvégienne',
            'DKK' => 'Couronne Danoise',
            'QAR' => 'Riyal Qatarien'
        ];
    }
}
