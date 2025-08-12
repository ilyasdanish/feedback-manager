<?php
// app/Console/Commands/FetchStockData.php

namespace App\Console\Commands;

use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Products;
use App\Models\SosInventory;

use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;

class FetchSosInventoryStockData extends Command
{
    protected $signature = 'fetch:sos-inventory-stock-data';
    protected $description = 'Fetch data from SOS Inventory Api and store it in the database';
    protected $sosApiUrl = 'https://api.sosinventory.com/';


    public function handle()
    {
        $sosInfo = $this->sosInventoryRefreshAccessToken();
        $client = new Client();
        $maxResults = 100; // Set your desired max results per batch

        try {
            $start = 1;

            do {
                $response = $client->get($this->sosApiUrl . "api/v2/item?type=Inventory%20Item&maxresults={$maxResults}&start={$start}", [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $sosInfo['access_token'],
                        'Content-Type'  => 'application/x-www-form-urlencoded',
                        'Host'          => 'api.sosinventory.com'
                    ],
                ]);

                $data = json_decode($response->getBody(), true);

                if ($data['status'] === 'ok') {
                    foreach ($data['data'] as $item) {
                        if (isset($item['sku']) && !empty($item['sku'])){
                            $stock = Products::where([
                                ['sku', '=', $item['sku']],
                                ['region', '=', 'US'],
                            ])->first();

                            if($stock && $stock['qty'] !== $item['available']){
                                $stock->update(['sku' => $item['sku'], 'qty' => $item['available'], 'region' => 'US']);
                            }elseif (!$stock){
                                Products::create(['sku' => $item['sku'], 'qty' => $item['available'], 'region' => 'US']);
                            }
                        }
                    }

                    $start += $maxResults; // Move to the next batch
                } else {
                    $this->error('Failed to fetch data from SOS Inventory API');
                }

            } while ($start <= $data['totalCount']);
            $this->info('All records saved successfully');
            //return response()->json(['message' => 'All records saved successfully']);

        } catch (\Exception $e) {
            //return response()->json(['error' => $e->getMessage()], 500);
            $this->error($e->getMessage());
        } catch (GuzzleException $e) {
            $this->error($e->getMessage());
        }
    }

    public function sosInventoryRefreshAccessToken(){
        $config = config('sosinventory');
        $sos_credentials = SosInventory::where([
            ['id', '=', 1],
        ])->first();
        if($sos_credentials->count() > 0){
            $refresh_access_token = $sos_credentials->refresh_token;
        }else{
            $refresh_access_token = $config['refresh_token'];
        }

        $client = new Client();

        try {
            $response = $client->post($this->sosApiUrl . 'oauth2/token', [
                'headers' => [
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'Host'         => 'api.sosinventory.com'
                ],
                'form_params' => [
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $refresh_access_token,
                ],
            ]);

            $data = json_decode($response->getBody(), true);

            // Process the response data as needed

            $dataArr = [
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'],
                'status' => 1
            ];

            SosInventory::where([
                ['id', '=', 1]
            ])->update($dataArr);
            return ['access_token' => $data['access_token'],'refresh_token' => $data['refresh_token']];

        } catch (\Exception $e) {
            Log::error($e->getMessage());
        } catch (GuzzleException $e) {
            Log::error($e->getMessage());
        }

    }
}
