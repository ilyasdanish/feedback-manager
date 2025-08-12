<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;
use RootInc\LaravelAzureMiddleware\Azure as Azure;
use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class AppAzure extends Azure
{
    protected $adminGroupId = '75019e21-ee32-44c1-8378-a565e4078736';
    protected $viewOnlyGroupId = '4560eef0-1a57-4293-a910-7faa6fff06a3';
    protected $isAuth = false;

    protected function success(Request $request, $access_token, $refresh_token, $profile)
    {
        $graph = new Graph();
        $graph->setAccessToken($access_token);

        if(!empty(env('AUTH_ADMIN_GROUP')))
            $this->adminGroupId = env('AUTH_ADMIN_GROUP');


         if(!empty(env('AUTH_VIEW_ONLY_GROUP')))
            $this->viewOnlyGroupId = env('AUTH_VIEW_ONLY_GROUP');

        $graph_user = $graph->createRequest("GET", "/me")
            ->setReturnType(Model\User::class)
            ->execute();

        $email = strtolower($graph_user->getUserPrincipalName());
        $request->session()->put('_rootinc_azure_profile_name', $graph_user->getGivenName() . ' ' . $graph_user->getSurname());
        $request->session()->put('_rootinc_azure_profile_email', $email);




        // Retrieve groups that the user is a member of
        $groups = $graph->createRequest("GET", "/me/memberOf")
            ->setReturnType(Model\Group::class)
            ->execute();

        //Log::info($email);
        //Log::info(print_r($groups, true));


        $userAuthorized = false;
        // Access the group IDs
        foreach ($groups as $group) {
            $groupId = $group->getId();

            if (in_array($groupId, [$this->adminGroupId, $this->viewOnlyGroupId])) {
                $userAuthorized = true;
                break;
            }
        }
        if ($userAuthorized) {
            $user = User::updateOrCreate(['email' => $email], [
                'name' => $graph_user->getGivenName() . ' ' . $graph_user->getSurname(),
                'password' => Hash::make(rand(10000, 100000000))
            ]);
            $request->session()->put('_rootinc_azure_user_authentic', 1);
            $user->account_type = 'Only View';
            foreach ($groups as $group) {
                $groupId = $group->getId();
                if ($groupId == $this->adminGroupId) {
                    $request->session()->put('_admin_authentic', 1);
                    $user->account_type = 'Admin';
                }
            }
            $user->update();
        }else{
            $request->session()->put('_rootinc_azure_user_authentic', 0);
            $request->session()->put('_admin_authentic', 0);
        }


        return parent::success($request, $access_token, $refresh_token, $profile);
    }
}
