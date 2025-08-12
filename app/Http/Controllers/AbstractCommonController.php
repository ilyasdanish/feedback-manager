<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use App\Models\FeedbackFormData;
use App\Models\Templates;
use App\Models\FeedbackComments;
use App\Models\FeedbackCommentsMedia;
use App\Models\Categories;
use App\Models\Statuses;
use Barryvdh\DomPDF\Facade\Pdf;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\Request;
use App\Models\Feedback;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;

abstract class AbstractCommonController extends Controller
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
        if($this->isAuth && $this->publicFunctions->isUserAuthentic($request) && $this->publicFunctions->getCurrentUserResources($request, $this->type)) {
            $rows = Feedback::select('*')
                ->with(['category' => function($query) {
                    $query->select('*');
                }])
                ->with(['comments' => function($query) {
                    $query->select('*');
                }])
                ->where('type', $this->type)
                ->get();
            return view('feedback.index', [
                "rows" => $rows,
                "type_controller" => $this->type_controller,
                "admin" => $this->publicFunctions->isAdminAuthentic($request),
                "statuses" => Statuses::where('type', $this->type)->orderBy('order', 'asc')->get(),
                "priorities" => $this->priorities,
            ]);
        }else{
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
    }

    public function viewBoard(Request $request)
    {
        if($this->isAuth && $this->publicFunctions->isUserAuthentic($request) && $this->publicFunctions->getCurrentUserResources($request, $this->type)) {
            return view('feedback.board', [
                "categories" =>Categories::where('category_type', $this->type)->orderBy('name', 'asc')->get(),
                "users" => $this->publicFunctions->getUsers($request,$this->type ),
                "admin" => $this->publicFunctions->isAdminAuthentic($request),
                "locations" => $this->publicFunctions->getLocations(),
                "type" => $this->type,
                "type_controller" => $this->type_controller,
                "statuses" =>  Statuses::where('status', 1)->where('type', $this->type)->orderBy('order', 'asc')->get()
            ]);
        }else{
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
    }

    public function add(Request $request){
        $row = Feedback::where('id', 0)->first();

        return view('feedback.add', [
            "row" =>$row,
            "categories" =>Categories::where('category_type', $this->type)->orderBy('name', 'asc')->get(),
            "type_controller" => $this->type_controller,
            "users" => $this->publicFunctions->getUsers($request,$this->type ),
            "locations" => $this->publicFunctions->getLocations(),
            "priorities" => $this->priorities
        ]);
    }

    public function viewReturnToBoard($id, Request $request){
        $row = Feedback::where('id', $id)->where('type', $this->type)
            ->with(['comments' => function($query) {
                $query->whereNull('parent_id')->get();
            }])
            ->first();

        return view('feedback.add', [
            "row" =>$row,
            "categories" =>Categories::where('category_type', $this->type)->orderBy('name', 'asc')->get(),
            "type_controller" => $this->type_controller,
            "users" => $this->publicFunctions->getUsers($request,$this->type ),
            'current_user' => $this->publicFunctions->getCurrentUser($request),
            "locations" => $this->publicFunctions->getLocations(),
            'isReturnToBoard' => true
            //'statuses' => ['Pending', 'Active', 'Paused', 'Finished']
        ]);
    }

    public function edit($id, Request $request){
        $row = Feedback::where('id', $id)->where('type', $this->type)
            ->with(['feedback_form_data'])
            ->with(['comments' => function($query) {
                $query->whereNull('parent_id')->get();
            }])
            ->get();
        if($row->count()) {
            $links = Feedback::select('id', 'name')
                ->where('type', $this->type)
                ->where('id', '!=', $row[0]->id)
                ->get();
        }else{
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
        return view('feedback.add', [
            "row" =>$row,
            "links" => $links && $links->count() ? $links : "",
            "categories" =>Categories::where('category_type', $this->type)->orderBy('name', 'asc')->get(),
            "type_controller" => $this->type_controller,
            "users" => $this->publicFunctions->getUsers($request,$this->type ),
            "locations" => $this->publicFunctions->getLocations(),
            "priorities" => $this->priorities,
            'current_user' => $this->publicFunctions->getCurrentUser($request),
            'isReturnToBoard' => false
            //'statuses' => ['Pending', 'Active', 'Paused', 'Finished']
        ]);
    }

    public function getTemplate(Request $request){
        $id = $request->input('template_id', 0);
        $category_id = $request->input('category_id');

        if ($id) {
            $templates = Templates::where('id', $id)->get();
            $dropdown = false; // When $id is present, it's a specific template so dropdown should be false.
        } else {
            $templates = Templates::where('category_id', $category_id)->get();
            $dropdown = count($templates) !== 1; // If there's exactly one record, dropdown should be false.
        }

        // Ensure $form_data is a collection
        $form_data = collect([]); // Replace this with your actual form data if available

        $data = [
            "rows" => $templates,
            "form_data" => $form_data,
            'dropdown' => $dropdown,
        ];

        return response()->json([
            'data' => view('feedback.template-data', $data)->render(),
            'success' => true,
        ]);

    }

    public function save(Request $request)
    {

        $id = $request->input('feedback_id');
        $data = $request->except('feedback_id', '_token');

        $user = $this->publicFunctions->getCurrentUser($request);

        $data['user_id'] = $user->id;
        $data['templateFields'] = [];
        $data['receiver_id'] = json_encode($data['receiver_id']);

        $data['type'] = $this->type; // 1 = Feedback, 2 = RMA, 3 = Support

        if(empty($data['template_id'])){
            return redirect::back()->withErrors('Please choose template.');
        }
        $feedData = [
            'name' => $data['name'],
            'template_id' => $data['template_id'],
            'category_id' => $data['category_id'],
            'location' => $data['location'],
            'receiver_id' => $data['receiver_id'],
            'type'  => $data['type'],
            'priority'  => $data['priority'] ?? null,
            'user_id' => $data['user_id'],
            'last_user_id' => $data['user_id']
        ];
        if($data['template_id']){
            $templateFields = Templates::where('id', $data['template_id'])->first();
            if(empty($templateFields)){
                return redirect::back()->withErrors('Associated template not found or deleted. Please change the template');
            }
            $data['templateFields'] = $templateFields->fields_data;
        }
        if(isset($id) && !empty($id)){
            if ($request->hasfile('photo')) {
                $files = [];
                foreach ($request->file('photo') as $file) {
                    $name = $file->getClientOriginalName();
                    $file->move(public_path() . '/images/', $name);
                    $files[] = $name;
                }
                $feedData['images'] = json_encode($files);
            }
            unset($feedData['user_id']);
            $feedback = Feedback::where('id', $id)->update($feedData);
            $this->addFormData($id, $data, $request);
            return redirect::back()->withSuccess('Updated Successfully!');
        }else {
            if ($request->hasfile('photo')) {
                $files = [];
                foreach ($request->file('photo') as $file) {
                    $name = $file->getClientOriginalName();
                    $file->move(public_path() . '/images/', $name);
                    $files[] = $name;
                }
                $data['images'] = json_encode($files);
            }

            $data['form_data'] = $data['templateFields'];

            // Status To-do
            $toDoStatus = $this->publicFunctions->getFirstStatus($this->type);
            $data['status_id'] = $toDoStatus->id ?? 1; // Please check the database value for To do
            $feedback = Feedback::create($data);
            $this->addFormData($feedback->id, $data, $request);

            /**
             * send notification to assignee
             */

            if (!empty($data['receiver_id'])) {

                foreach (json_decode($data['receiver_id']) as $receiver) {

                    $userReceiver = $this->publicFunctions->getUserById($receiver);

                    $category = Categories::find($feedback->category_id);

                    $notificationData = [];
                    $notificationData[] = "<h2 class=\"card-title\">Dear {$userReceiver->name},</h2>";
                    $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">A new <span style='color: #0d6efd;'>{$category->name}</span> {$this->type_controller} has been added.</h4>";
                    $notificationData[] = "<p class=\"card-text\"><strong>{$this->type_controller} form title:</strong>{$feedback->name}</p>";
                    $notificationData[] = "<p class=\"card-text\"><strong>Added by:</strong> {$feedback->user->name}</p>";
                    $notificationData[] = "<p class=\"card-text\"><strong>Added on:</strong> " . date('D, d M Y') . "</p>";

                    $url = route("{$this->type_controller}.view", $feedback->id);
                    $notificationData[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the item.</a></p>';
                    $this->publicFunctions->createNotification([
                        'title' => "A new {$this->type_controller} has been included within your system.",
                        'type' => 'alert',
                        'content' => implode('', $notificationData),
                        'timestamp' => now(),
                        'user' => $userReceiver->name,
                        'user_email' => $userReceiver->email,
                        'actions' => []
                    ]);

                    $notificationData = ['content' => implode('', $notificationData)];

                    $this->publicFunctions->sendNotification($userReceiver->email, "A new {$category->name} {$this->type_controller} has been added.", $notificationData);
                }
            }
            if(isset($data['returnToBoard']) && $data['returnToBoard']){
                return redirect::route("{$this->type_controller}.view.board")->withSuccess($feedback->name . ' submitted successfully!');
            }
            return redirect::route("{$this->type_controller}.index")->withSuccess('Added Successfully!');
        }
    }

    protected function addFormData($feedback_id, $data, $request){
        if(count(json_decode($data['templateFields']))) {
            // User name
            $user = $this->publicFunctions->getCurrentUser($request);
            foreach(json_decode($data['templateFields']) as $field) {
                if (in_array($field->type, ['header', 'paragraph'])) {
                    continue;
                }
                $meta = [
                    'feedback_id' => $feedback_id,
                    'label_name' => $field->name,
                    'label' => strip_tags($field->label),
                    'value' => isset($data[$field->name]) && is_array($data[$field->name]) ? json_encode($data[$field->name]) : $data[$field->name] ?? "",
                    'user_id' => $user->id
                ];


                if ($field->type == 'file') {
                    if ($request->hasfile($field->name)) {
                        $files = [];
                        foreach ($request->file($field->name) as $file) {
                            $name = $file->getClientOriginalName();
                            $file->move(public_path() . '/images/', $name);
                            $files[] = $name;
                        }
                        $meta['value'] = json_encode($files);
                    }
                }

                $feedback_meta = FeedbackFormData::where([
                    ['feedback_id', '=', $feedback_id],
                    ['label_name', '=', $field->name],
                ])->first();
                if ($feedback_meta) {
                    $feedback_meta->update($meta);
                } else {
                    $feedback_meta = FeedbackFormData::create($meta);
                }
            }
        }
    }

    public function destroy($id)
    {
        Feedback::where('id', $id)->delete();
        return redirect::route("{$this->type_controller}.index")->withSuccess('Deleted Successfully!');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|void
     */

    public function categories(Request $request)
    {
        if($this->isAuth && $this->publicFunctions->isUserAuthentic($request)) {
            return view('feedback.category.index', [
                "rows" =>Categories::where('category_type', $this->type)->orderBy('name', 'asc')->get(),
                "type_controller" => $this->type_controller,
            ]);
        }else{
            echo '<p>You don\'t have sufficient permission to view this page!</p>';
        }
    }

    public function getCategory(Request $request){
        $row = Categories::where('id', 0)->first();
        return view('feedback.category.add', [
            "row" => $row,
            'type' => $this->type,
            "type_controller" => $this->type_controller,
        ]);
    }

    public function editCategory($id, Request $request){
        $row = Categories::where('id', $id)->first();
        return view('feedback.category.add', [
            "row" =>$row,
            'type' => $this->type,
            "type_controller" => $this->type_controller
        ]);
    }

    public function addOrUpdateCategory(Request $request)
    {
        $id = $request->input('category_id');
        $data = $request->except('category_id', '_token');

        if(empty($data['user_id'])){
            $user = $this->publicFunctions->getCurrentUser($request);
            $data['user_id'] = $user->id;
        }
        if(isset($id) && !empty($id)){
            Categories::where('id', $id)->update($data);
            return redirect::route("{$this->type_controller}.categories")->withSuccess('Updated Successfully!');
        }else{
            $type = Categories::where([
                ['name', '=', $data['name']],
                ['category_type', '=', $data['category_type']],
            ])->first();
            if($type){
                return redirect::back()->withErrors('Category already exists for type ' . $data['category_type']);
            }
            Categories::create($data);
            if(isset($data['with_new'])){
                return redirect::route("{$this->type_controller}.category.get")->withSuccess('Added Successfully!');
            }
            return redirect::route("{$this->type_controller}.categories")->withSuccess('Added Successfully!');
        }
    }

    public function categoryDestroy($id)
    {
        Categories::where('id', $id)->delete();
        return redirect::route("{$this->type_controller}.categories")->withSuccess('Deleted Successfully!');
    }

    public function saveComments(Request $request)
    {

        $id = $request->input('feedback_id');
        // return redirect()->route("{$this->type_controller}.view", $id)->withSuccess('Comment added successfully!');


        $feedback = Feedback::with('category', 'comments')->find($id);

        $current_user = $this->publicFunctions->getCurrentUser($request);

        $notificationUsers = [];

        $feedbackUser = $this->publicFunctions->getUserById($feedback->user_id);
        $notificationUsers[] = $feedbackUser->id;

        $assignedUser = $this->publicFunctions->getUserByIds(json_decode($feedback->receiver_id));

        $receiver_id = '';

        foreach ($assignedUser as $receiver) {
            if ($feedbackUser->id != $receiver->id) {
                $notificationUsers[] = $receiver->id;
                //$receiver_id = $assignedUser->id;
            }
        }

        if ($request->filled('parent_id')) {
            $parent = FeedbackComments::find($request->input('parent_id'));
            $receiver_id = $parent->user_id;
            $notificationUsers[] = $receiver_id;
        } elseif ($feedback->comments->isNotEmpty()) {
            $notificationUsers = array_merge($notificationUsers, $feedback->comments->pluck('user_id')->unique()->toArray());
        }

        if($taggedUsers = $this->publicFunctions->getTagedUsers($request))
            $notificationUsers = array_merge($notificationUsers,$taggedUsers);

        $notificationUsers = array_diff(array_unique($notificationUsers), [$current_user->id]);

        $commentBody = $this->publicFunctions->getTagedLinks($request, 'comments', $this->type_controller);

        $commentData = [
            'user_id' => $current_user->id,
            'feedback_id' => $id,
            'parent_id' => $request->input('parent_id'),
            'body' => $commentBody
        ];

        $feedbackComment = FeedbackComments::create($commentData);

        if ($request->hasfile('comments-media')) {
            foreach ($request->file('comments-media') as $file) {
                $name = $file->getClientOriginalName();
                $file->move(public_path() . '/images/', $name);
                FeedbackCommentsMedia::create([
                    'comment_id' => $feedbackComment->id,
                    'file_path' => $name
                ]);
            }
        }


        if (!empty($notificationUsers)) {
            foreach ($notificationUsers as $notify) {
                $user = $this->publicFunctions->getUserById($notify);
                $metaNotificationContent = [
                    "<h2 class=\"card-title\">Dear {$user->name},</h2>",
                    "<h4 class=\"card-text card-subtitle mb-2 text-muted\">{$current_user->name} added a comment to {$this->type_controller} {$feedback->id}.</h4>",
                    "<p class=\"card-text\">{$feedback->name}</p>",
                    "<p>&nbsp;</p><p class=\"card-text\">{$feedbackComment->body}</p>"
                ];

                $url = route("{$this->type_controller}.view", $feedback->id);
                $metaNotificationContent[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the item.</a></p>';

                $this->publicFunctions->createNotification([
                    'title' => "{$current_user->name} added a comment to {$this->type_controller} {$feedback->id}.",
                    'type' => 'comment',
                    'content' => implode('', $metaNotificationContent),
                    'timestamp' => now(),
                    'user' => $user->name,
                    'user_email' => $user->email,
                    'actions' => []
                ]);

                $metaNotificationContent = ['content' => implode('', $metaNotificationContent)];
                $this->publicFunctions->sendNotification($user->email, "{$this->type_controller} {$feedback->id} - {$feedback->name}", $metaNotificationContent);
            }
        }

        return redirect()->route("{$this->type_controller}.view", $feedback->id)->withSuccess('Comment added successfully!');
    }

    public function saveStatus(Request $request){
        $data = $request->except('_token');

        $statuses = [];
        foreach ($data['tasks'] as $key => $statusRow){
            if(empty($statusRow['title'])) continue;
            $rowData = [
                'name' => $statusRow['title'],
                'status' => $statusRow['status'],
                'mark_closed' => $statusRow['mark'],
                'order' => $key + 1,
                'type' => $this->type,
                'color' => $statusRow['color']
            ];
            if(!empty($statusRow['rowId']))
                $status = Statuses::where('id', $statusRow['rowId'])->where('type', $this->type)->first();
                if(!$status->count())
                    $status = Statuses::where('name', $statusRow['title'])->where('type', $this->type)->first();
            else
                $status = Statuses::where('name', $statusRow['title'])->where('type', $this->type)->first();

            if($status){
                $status->update($rowData);
                $statuses[] = $status;
            }else{
                $status = Statuses::create($rowData);
                $statuses[] = $status;
            }
        }

        return response()->json([
            'data'=> $statuses,
            'success' => true,
        ]);
    }

    public function deleteStatus(Request $request)
    {
        if(!$this->publicFunctions->isAdminAuthentic($request)){
            return response()->json([
                'success' => false,
                'message' => $this->publicFunctions::INSUFFICIENT_PERMISSION,
            ], 500);
        }

        try {
            // Retrieve the status ID from the request
            $data = $request->except('_token');
            // Attempt to delete the status
            Statuses::where('id', $data['status_id'])
                ->where('type', $this->type)
                ->delete();

            return response()->json([
                'success' => true,
            ]);

        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateTaskStatus(Request $request)
    {
        // Retrieve the task ID and new status ID from the request
        $taskId = $request->input('task_id');
        $newStatusId = $request->input('status_id');

        // Find the task by ID
        $task = Feedback::findOrFail($taskId);


        // Get current user
        $current_user = $this->publicFunctions->getCurrentUser($request);

        // Old Status
        $oldStatus = $this->publicFunctions->getStatusById($task->status_id);

        // New Status
        $newStatus = $this->publicFunctions->getStatusById($newStatusId);

        // Update the status ID of the task
        $task->status_id = $newStatusId;
        $task->save();
        $notificationUsers = [];
        $notificationUsers[] = $task->user_id;
        $assignedUser = $this->publicFunctions->getUserByIds(json_decode($task->receiver_id));

        if($assignedUser->isNotEmpty()) {
            foreach ($assignedUser as $receiver) {
                if ($task->user_id != $receiver->id) {
                    $notificationUsers[] = $receiver->id;
                }
            }
        }


        $notificationUsers = array_diff(array_unique($notificationUsers), [$current_user->id]);
        if(!empty($notificationUsers)){
            foreach ($notificationUsers as $notify) {
                $user = $this->publicFunctions->getUserById($notify);
                $metaNotificationContent = [
                    "<h4 class=\"card-text card-subtitle mb-2 text-muted\">{$this->type_controller} {$task->id} state was changed to {$newStatus->name}.</h4>",
                    "<p class=\"card-text\">{$task->name}</p>"
                ];

                $metaNotificationContent[] ="<p class=\"card-text\"><strong>Changed By:</strong> {$current_user->name}</p>";
                $metaNotificationContent[] ="<p class=\"card-text\"><strong>State:</strong> {$oldStatus->name} -> $newStatus->name</p>";

                $url = route("{$this->type_controller}.view", $task->id);
                $metaNotificationContent[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the item.</a></p>';




                $this->publicFunctions->createNotification([
                    'title' => "{$current_user->name} has changed the status for {$this->type_controller} {$task->id}.",
                    'type' => 'notifications',
                    'content' => implode('', $metaNotificationContent),
                    'timestamp' => now(),
                    'user' => $user->name,
                    'user_email' => $user->email,
                    'actions' => []
                ]);

                $metaNotificationContent = ['content' => implode('', $metaNotificationContent)];
                $this->publicFunctions->sendNotification($user->email, "Feedback form #{$task->id} status changed!", $metaNotificationContent);
            }
        }

        // Optionally, you can return a response indicating success or failure
        return response()->json(['message' => 'Task status updated successfully', 'data' => $request->all()]);
    }

    /**
     * @throws GuzzleException
     */
    public function viewReport($id, Request $request){
        $row = Feedback::where('id', $id)
            ->with(['feedback_form_data'])
            ->with(['comments' => function($query) {
                $query->whereNull('parent_id')->get();
            }])
            ->get();

        $user = $this->publicFunctions->getCurrentUser($request);

        if($this->publicFunctions->isAdminAuthentic($request) || in_array($user->id, json_decode($row[0]->receiver_id))) {
            return view('feedback.report', [
                "row" => $row,
                "priorities" => $this->priorities,
                "type_controller" => $this->type_controller,
            ]);
        }else{
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
    }

    public function printReport($id, Request $request){
        $row = Feedback::where('id', $id)
            ->with(['feedback_form_data'])
            ->with(['comments' => function($query) {
                $query->whereNull('parent_id')->get();
            }])
            ->get();

        $user = $this->publicFunctions->getCurrentUser($request);

        if($this->publicFunctions->isAdminAuthentic($request) || in_array($user->id, json_decode($row[0]->receiver_id))) {

            $pdf = PDF::loadView('feedback.pdf-report', [
                "row" => $row,
                "priorities" => $this->priorities,
                "type_controller" => $this->type_controller,
            ]);
//            return view('feedback.pdf-report', [
//                "row" => $row,
//                "priorities" => $this->priorities,
//                "type_controller" => $this->type_controller,
//            ]);
            return $pdf->download('report-' . date('d-M-Y', strtotime($row[0]->created_at)) . '-' . str_replace(' ', '-', $row[0]->user->name) . '.pdf');
        }else{
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
    }

}
