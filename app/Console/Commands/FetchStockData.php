<?php
// app/Console/Commands/FetchStockData.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Products;
use Illuminate\Support\Facades\Log;

class FetchStockData extends Command
{
    protected $signature = 'fetch:james-stock-data';
    protected $description = 'Fetch data from the API James and James fulfilment and store it in the database';

    public function handle()
    {
        $apiKey = config('services.james.api_key');
        $apiUrl = "https://api.controlport.co.uk/api/1/stock?api_key={$apiKey}";
        //$this->info($apiUrl);
        $response = Http::get($apiUrl);
        //Log::info(print_r($response, true));
        if ($response->successful()) {
            $data = $response->json();
            //Log::info(print_r($data, true));
            if (isset($data['success']) && $data['success']) {
                $stocks = $data['stock'];
                foreach ($stocks as $sku => $qty) {
                    if (isset($sku) && !empty($sku)){
                        $stock = Products::where([
                            ['sku', '=', $sku],
                            ['region', '=', 'EU'],
                        ])->first();

                        if($stock && $stock['qty'] !== $qty){
                            $stock->update(['sku' => $sku, 'qty' => $qty, 'region' => 'EU']);
                        }elseif (!$stock){
                            Products::create(['sku' => $sku, 'qty' => $qty, 'region' => 'EU']);
                        }
                    }
                }

                $this->info('J&J Stock data fetched and stored successfully.');
            } else {
                $this->error('API request was successful, but API response indicates an error.');
            }
        } else {
            $this->error('J&J Failed to fetch stock data from the API.');
        }
    }
}
