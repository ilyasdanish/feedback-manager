<?php
// app/Console/Commands/FetchStockData.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Products;
use App\Models\QuickbooksCredentials;

use Illuminate\Support\Facades\Log;
use QuickBooksOnline\API\DataService\DataService;
use QuickBooksOnline\API\Data\IPPCustomer;
use QuickBooksOnline\API\Data\IPPItem;
use QuickBooksOnline\API\Exception\SdkException;
use QuickBooksOnline\API\Exception\ServiceException;
use QuickBooksOnline\API\Facades\Customer;

class FetchQuickbooksStockData extends Command
{
    protected $signature = 'fetch:quickbooks-stock-data';
    protected $description = 'Fetch data from the API quickbooks and store it in the database';

    /**
     * @throws SdkException
     * @throws \Exception
     */
    public function handle()
    {
        $config = config('quickbooks');
        $qbInfo = $this->quickbookRefreshAccessToken();
        $dataService = DataService::Configure([
            'auth_mode' => 'oauth2',
            'ClientID' => $config['client_id'],
            'ClientSecret' => $config['client_secret'],
            'RedirectURI' => $config['redirect_uri'],
            'accessTokenKey' => $qbInfo['access_token'],
            'refreshTokenKey' => $qbInfo['refresh_token'],
            'QBORealmID' => $config['realm_id'],
            'baseUrl' => $config['base_url'],
        ]);

        $error =  $dataService->getLastError();
        if($error) {
            $this->error("The Status code is: " . $error->getHttpStatusCode());
            $this->error("The Response message is: " . $error->getResponseBody());
            echo "The Status code is: " . $error->getHttpStatusCode() . "\n";
            echo "The Response message is: " . $error->getResponseBody() . "\n";
        }else{
            $query = "select * from Item where Type='Inventory'";
            $items = $dataService->Query($query);
            if($items){
                foreach ($items as $item) {
                    //Log::info($item->Name);
                    if (isset($item->Sku) && !empty($item->Sku)){
                        $stock = Products::where([
                            ['sku', '=', $item->Sku],
                            ['region', '=', 'US'],
                        ])->first();

                        if($stock && $stock['qty'] !== $item->QtyOnHand){
                            $stock->update(['sku' => $item->Sku], ['qty' => $item->QtyOnHand], ['region' => 'US']);
                        }elseif (!$stock){
                            Products::create(['sku' => $item->Sku], ['qty' => $item->QtyOnHand], ['region' => 'US']);
                        }
                    }
                }
            }
        }


    }

    /**
     * @throws ServiceException
     * @throws SdkException
     */
    public function quickbookRefreshAccessToken(){
        $config = config('quickbooks');
        $quickbook_credentials = QuickbooksCredentials::where([
            ['id', '=', 1],
        ])->first();
        if($quickbook_credentials->count() > 0){
            $access_token = $quickbook_credentials->access_token;
            $refresh_access_token = $quickbook_credentials->refresh_token;
        }else{
            $access_token = $config['access_token'];
            $refresh_access_token = $config['refresh_token'];
        }

        $dataService = DataService::Configure([
            'auth_mode' => 'oauth2',
            'ClientID' => $config['client_id'],
            'ClientSecret' => $config['client_secret'],
            'RedirectURI' => $config['redirect_uri'],
            'accessTokenKey' => $access_token,
            'refreshTokenKey' => $refresh_access_token,
            'QBORealmID' => $config['realm_id'],
            'baseUrl' => $config['base_url'],
        ]);

        $OAuth2LoginHelper = $dataService->getOAuth2LoginHelper();
        $accessTokenObj = $OAuth2LoginHelper->refreshAccessTokenWithRefreshToken($config['refresh_token']);
        $accessTokenValue = $accessTokenObj->getAccessToken();
        $refreshTokenValue = $accessTokenObj->getRefreshToken();

        $dataArr = [
            'client_id' => $config['client_id'],
            'client_secret' => $config['client_secret'],
            'redirect_uri' => $config['redirect_uri'],
            'access_token' => $accessTokenValue,
            'refresh_token' => $refreshTokenValue,
            'realm_id' => $config['realm_id'],
            'base_url' => $config['base_url'],
            'status' => 1
        ];

        QuickbooksCredentials::where([
            ['id', '=', 1]
        ])->update($dataArr);
        return ['access_token' => $accessTokenValue,'refresh_token' => $refreshTokenValue];
    }
}
