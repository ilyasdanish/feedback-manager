<?php

namespace App\Http\Services;

use App\Models\Feedback;
use App\Models\Statuses;
use Notification;
use App\Models\Configuration;
use App\Models\Notifications;
use App\Models\SuperLogs;
use App\Models\User;
use App\Notifications\CustomNotification;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PublicFunctions
{
    protected $localDirectoryArray = [
        'serial_label_data_file_location',
        'packing_label_data_file_location',
        'box_label_data_file_location'
    ];

    protected $baseUrl = "https://login.microsoftonline.com/";
    protected $graphUrl = "https://graph.microsoft.com/";

    protected $route2 = "/oauth2/v2.0/";
    protected $route = "/oauth2/";
    protected $graphVersion = "v1.0";

    protected $groupsIds = [];

    protected $statuses = ['Pending', 'In-progress', 'Paused', 'Finished'];
    protected $locations = ['AU' => "Australia", 'US' => 'United States', 'EU' => "Europe/UK", 'AE' => "United Arab Emirates", "CN" => "China/Hong Kong"];

    protected $categoriesType = [1 => 'Feedback', 2 => 'RMA', 3 => 'Support'];

    protected $immediateCorrection = ['Quarantine', 'Rework', 'NA'];

    protected $correctActionTaken = ['Quarantine', 'Recycle', 'Regrade', 'Repair', 'Return to supplier', 'Rework', 'Scrap', 'Use as is'];

    const INSUFFICIENT_PERMISSION = '<p>You don\'t have sufficient permission to view this page!</p>';

    public function __construct()
    {
        $this->groupsIds[env('AUTH_VIEW_ONLY_GROUP')] = 'Only View';
        $this->groupsIds[env('AUTH_ADMIN_GROUP')] = 'Admin';
    }

    /**
     * Unique id/number
     * @return string
     */
    public function uniqueId(): string
    {
       $now = (string)microtime();
       $now = explode(' ', $now);
       $unique_id = $now[1].str_replace('.', '', $now[0]);
       unset($now);
       return $unique_id;
    }


    /**
     * @param Request $request
     * @return bool true | false
     */
    public function isUserAuthentic(Request $request): bool
    {
        if($request->session()->get('_rootinc_azure_user_authentic'))
            return true;
        return false;
    }

    /**
     * @param Request $request
     * @return bool true | false
     */
    public function isSuperAdminAuthentic(Request $request): bool
    {
        if($request->session()->get('_super_admin_authentic'))
            return true;
        return false;
    }

    /**
     * @param Request $request
     * @return bool true | false
     */
    public function isAdminAuthentic(Request $request): bool
    {
        if($request->session()->get('_admin_authentic') || $this->isSuperAdminAuthentic($request))
            return true;
        return false;
    }

    public function getUserName(Request $request){
        if($name = $request->session()->get('_rootinc_azure_profile_name'))
            return $name;
    }

    public function getUserEmail(Request $request){
        if($name = $request->session()->get('_rootinc_azure_profile_email'))
            return $name;
    }

    public function getUsers(Request $request, $type = 1){
        $users = [];
        foreach (User::all() as $user){
            if(in_array($type, json_decode($user->resources)))
                $users[$user->id] = $user->name;
        }

        return $users;
    }

    public function getUserByIds($ids){
        return User::whereIn('id', $ids)->get();
    }

    public function getUserById($id){
        return User::where('id', $id)->first();
    }

    public function getCurrentUser(Request $request){
        return User::where('email', $this->getUserEmail($request))->first();
    }

    public function getUserByEmail($email){
        return User::where('email', $email)->first();
    }

    public function getTagedUsers(Request $request, $textarea = 'comments'){
        $commentsArea = $request->input($textarea);
        // Extract tagged users' names from comments area
        preg_match_all('/@([a-zA-Z]+)/', $commentsArea, $matches);
        $taggedPeople = $matches[1]; // Array of tagged users from the textarea

        // Normalize tagged names by removing spaces
        $normalizedTaggedNames = array_map(function($name) {
            return str_replace(' ', '', $name);
        }, $taggedPeople);

        // Fetch users from the database and normalize their names
        $users = User::all()->mapWithKeys(function ($user) {
            return [str_replace(' ', '', $user->name) => $user->id];
        });

        // Find matching users
        $matchedUsers = $users->only($normalizedTaggedNames);

        // Get the IDs of matched users
        return $matchedUsers->values()->toArray();
    }

    public function getTagedLinks(Request $request, $textarea = 'comments', $type = 'feedback'){
        $commentsArea = $request->input($textarea);
        // Replace #id with <a href="route()">#id</a>
        return preg_replace_callback('/#(\d+)/', function ($matches) use ($type) {
            $id = $matches[1];
            $feedback = Feedback::find($id);
            $url = route("{$type}.view", $id); // Adjust route name as needed
            return '<a href="' . $url . '">#' . $feedback->name . '</a>';
        }, $commentsArea);
    }

    public function getCurrentUserResources(Request $request, $id){
        $user = $this->getCurrentUser($request);

        if($user && in_array($id, json_decode($user->resources)))
            return true;

        return false;
    }

    /**
     * @param Request $request
     * @return array
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function syncUsers(Request $request){
        $client = new Client();
        $token = $this->getToken($request);
        $users = [];
        if(!empty($token)) {
            foreach ($this->groupsIds as $key => $group) {
                $response = $client->get($this->graphUrl . $this->graphVersion . "/groups/{$key}/members", [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token
                    ],
                ]);

                $data = json_decode($response->getBody(), true);
                if(isset($data['value']) && !empty($data['value'])){
                    foreach ($data['value'] as $user){
                        $email = $user['userPrincipalName'];
                        $name = $user['displayName'];
                        $user = User::updateOrCreate(['email' => $email], [
                            'name' => $name,
                            'password' => Hash::make(rand(10000, 100000000))
                        ]);
                        if($user) {
                            $user->account_type = $group;
                            $user->update();
                        }
                    }

                }
            }
        }
    }

    public function getToken(Request $request)
    {
        $client = new Client();
        try {
            $response = $client->request('POST', $this->baseUrl . config('azure.tenant_id') . $this->route2 . "token", [
                'form_params' => [
                    'grant_type' => 'client_credentials',
                    'client_id' => config('azure.client.id'),
                    'client_secret' => config('azure.client.secret'),
                    'scope' => 'https://graph.microsoft.com/.default',
                ]
            ]);

            $contents = json_decode($response->getBody()->getContents());
            $request->session()->put('_enttec_azure_access_token', $contents->access_token);
            return $contents->access_token;
        } catch(RequestException $e) {
            Log::error($e->getMessage());
        }

        return '';

    }

    /**
     * @return array
     */
    public function getStatuses($type){
        $data = Statuses::where('status', 1)->where('type',$type)->orderBy('order', 'asc')->get();
        $statuses = [];
        foreach ($data as $status){
            $statuses[$status->id] = $status->name;
        }
        return $statuses;
    }

    /**
     * @return array
     */
    public function getAllStatuses(){
        $data = Statuses::orderBy('order', 'asc')->get();
        $statuses = [];
        foreach ($data as $status){
            $statuses[$status->id] = $status->name;
        }
        return $statuses;
    }

    /**
     * @return mixed
     */

    public function getFirstStatus($type){
        return Statuses::where('status', 1)->where('type',$type)->orderBy('order', 'asc')->first();
    }

    /**
     * @return mixed
     */
    public function getCompletedStatus($type){
        return Statuses::where('status', 1)->where('type',$type)->where('mark_closed', 1)->orderBy('order', 'asc')->first();
    }

    /**
     * @param $id
     * @return mixed
     */
    public function getStatusById($id){
        return Statuses::where('status', 1)->where('id', $id)->first();
    }

    /**
     * @param $title
     * @return mixed
     */
    public function getStatusByTitle($title, $type){
        return Statuses::where('status', 1)->where('type',$type)->where('name', $title)->first();
    }

    public function sendNotification($customEmail, $subject, $data)
    {
        try {
            $user = User::where('email', $customEmail)->first();
            if ($user) {
                Notification::send($user, new CustomNotification($customEmail, $subject, $data));
            } else {
                Log::error("User not found for email: $customEmail");
            }
        } catch (\Exception $e) {
            Log::error("Error sending notification: " . $e->getMessage());
        }

    }

    public function createNotification($data)
    {
        try {
            $notification =  Notifications::create($data);

            foreach ($data['actions'] as $actionData) {
                $notification->actions()->create($actionData);
            }
        }catch (\Exception $e){
            Log::error($e->getMessage());
        }

    }

    public static function getTimeAgo($date)
    {
        $timestamp = strtotime($date);

        $strTime = array("second", "minute", "hour", "day", "month", "year");
        $length = array("60", "60", "24", "30", "12", "10");

        $currentTime = time();
        if ($currentTime >= $timestamp) {
            $diff = time() - $timestamp;
            for ($i = 0; $diff >= $length[$i] && $i < count($length) - 1; $i++) {
                $diff = $diff / $length[$i];
            }

            $diff = round($diff);
            $s = '';
            if ($diff > 1) {
                $s = 's';
            }
            return $diff . " " . $strTime[$i] . $s . " ago ";
        }
    }

    public function getImmediateCorrections(){
        return $this->immediateCorrection;
    }

    public function getCorrectActionTaken(){
        return $this->correctActionTaken;
    }

    public function getCategoryTypes(){
        return $this->categoriesType;
    }

    public function getLocations(){
        return $this->locations;
    }
}
