<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Notifications;
use App\Models\NotificationActions;
use App\Notifications\CustomNotification;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Notifications\Notifiable;
class NotificationsController extends Controller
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
    //
    public function index(Request $request)
    {
        if($this->isAuth && $this->publicFunctions->isUserAuthentic($request)) {
            $notifications = Notifications::where('user_email', $this->publicFunctions->getUserEmail($request))->orderBy('id', 'desc')->get();
            return view('notifications.index', compact('notifications'));
        }else{
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
    }

    public function show($id, Notifications $notification)
    {
        $notification = Notifications::find($id);
        $notification->load('actions');
        $notification->read = 1;
        $notification->update();
        return view('notifications.show', compact('notification'));
    }

    public function getUnreadNotificationsWithCount(Request $request)
    {
        $unreadNotifications = Notifications::where('read', false)
            ->where('user_email', $this->publicFunctions->getUserEmail($request))
            ->orderByDesc('timestamp')
            ->take(3)
            ->get();

        $unreadCount = Notifications::where('read', false)
            ->where('user_email', $this->publicFunctions->getUserEmail($request))
            ->count();

        return [
            'notifications' => $unreadNotifications,
            'unreadCount' => $unreadCount,
        ];
    }

    public function sendNotification($customEmail, $data)
    {
        try {
            // Notify the custom email address via email
            $user = User::where('email', $customEmail);
            //$notification = new Notification();
            $user->notify(new CustomNotification($customEmail, $data));
        }catch (\Exception $e){
            Log::error($e->getMessage());
        }

    }
}
