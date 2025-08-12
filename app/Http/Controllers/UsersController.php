<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Process;
use Illuminate\Support\Facades\Redirect;
class UsersController extends Controller
{
    protected $isAuth = false;
    /**
     * @var PublicFunctions
     */
    protected $publicFunctions;

    public function __construct()
    {
        if(env('ENABLE_USER_AUTH')) {
            $this->middleware('azure');
            $this->isAuth = true;
        }
        $this->publicFunctions = new PublicFunctions();
    }

    public function index(Request $request)
    {
        if($this->isAuth && $this->publicFunctions->isAdminAuthentic($request)) {
            return view('users.index', [
                "rows" =>User::all(),
                "types" => $this->publicFunctions->getCategoryTypes()
            ]);
        }else{
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
    }

    public function add(Request $request)
    {
        if(!$this->publicFunctions->isAdminAuthentic($request)) {
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
        $this->publicFunctions->syncUsers($request);
        return redirect::route('users')->withSuccess('Users synchronize successfully!');
    }

    public function changeResources(Request $request)
    {
        try {
            // Check if the user has the necessary permissions
            if (!$this->publicFunctions->isAdminAuthentic($request)) {
                return response()->json([
                    'success' => false,
                    'message' => $this->publicFunctions::INSUFFICIENT_PERMISSION,
                ]);
            }

            // Retrieve the data from the request except for the '_token'
            $data = $request->except('_token');

            // Find the user by ID
            $user = User::find($data['user_id']);

            // If user exists, update their resources
            if ($user) {
                $user->resources = $data['resources'];
                $user->update();

                return response()->json([
                    'user' => $user,
                    'success' => true,
                ]);
            }

            // If user not found, return failure response
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ]);

        } catch (\Exception $e) {
            // Catch any exception and return a failure response
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

}
