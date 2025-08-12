<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\InspectionSectionsMetaNotification;
use App\Models\QualityAlerts;
use App\Models\QualityAlertTypes;
use Notification;
use App\Http\Services\PublicFunctions;
use App\Models\Inspections;
use App\Models\InspectionSections;
use App\Models\InspectionSectionsMeta;
use App\Models\InspectionSectionsMetaMedia;
use App\Models\InspectionSectionsMetaNotes;
use App\Models\Notifications;
use App\Models\Process;
use App\Models\Products;
use App\Models\Sections;
use App\Models\User;
use App\Notifications\CustomNotification;
use Illuminate\Http\Request;
use App\Models\Templates;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
class TemplatesController extends Controller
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
            return view('templates.index', [
                "rows" =>Templates::all()
            ]);
        }else{
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
    }

    public function get(Request $request){
        if(!$this->publicFunctions->isAdminAuthentic($request)) {
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }

        $row = Templates::where('id', 0)->first();
        $categories = Categories::orderBy('category_type', 'asc')
            ->get()
            ->groupBy('category_type');

        return view('templates.add', [
            "row" => $row,
            "categories" => $categories,
            'types' => $this->publicFunctions->getCategoryTypes()
        ]);
    }

    public function edit($id, Request $request){
        if(!$this->publicFunctions->isAdminAuthentic($request)) {
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }

        $row = Templates::where('id', $id)
            ->with(['category'])
            ->first();

        $categories = Categories::orderBy('category_type', 'asc')
            ->get()
            ->groupBy('category_type');

        return view('templates.add', [
            "row" =>$row,
            "categories" => $categories,
            'types' => $this->publicFunctions->getCategoryTypes()
            ]);
    }

    public function add(Request $request)
    {
        if(!$this->publicFunctions->isAdminAuthentic($request)) {
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }

        $id = $request->input('template_id');
        $data = $request->except('template_id', '_token');
        $user = $this->publicFunctions->getCurrentUser($request);
        $templateData = [
            'name' => $data['template_name'],
            'description' => $data['template_description'],
            'category_id' => $data['category_id'],
            'fields_data' => $data['fields_data'],
            'user_id' => $user->id
        ];

        if(isset($id) && !empty($id)){
            Templates::where('id', $id)->update($templateData);
            //$this->addSectionData($id, $data);
            return redirect::route('templates')->withSuccess($data['template_name'] . ' Updated Successfully!');
        }else{
            $templates = Templates::where([
                ['name', '=', $data['template_name']],
            ])->get();
            if($templates){
               // return redirect::back()->withErrors('Template name already exists');
                //$templateData['name'] = $templateData[];
                $concat = '';
                foreach ($templates as $temp){
                    $concat .= '--copy';
                }

                $templateData['name'] = $templateData['name'] . $concat;
            }
            $template = Templates::create($templateData);
            //$this->addSectionData($template->id, $data);
            return redirect::route('templates')->withSuccess($templateData['name'] . ' Added Successfully!');
        }
    }



    public function duplicate($id, Request $request)
    {
        if(!$this->publicFunctions->isAdminAuthentic($request)) {
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }

        $template = Templates::where('id', $id)->first();
        $user = $this->publicFunctions->getCurrentUser($request);
        $templateData = [
            'name' => $template->name . '--copy',
            'description' =>  $template->description,
            'category_id' =>  $template->category_id,
            'fields_data' =>  $template->fields_data,
            'user_id' => $user->id
        ];


        $copy_template = Templates::create($templateData);

       // $this->copySectionData($template->id, $copy_template->id, $request);
        return redirect::route('templates')->withSuccess($copy_template->name . ' copied successfully!');
    }



    public function destroy($id, Request $request)
    {
        if(!$this->publicFunctions->isAdminAuthentic($request)) {
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
        Templates::where('id', $id)->delete();
        return redirect::route('templates')->withSuccess('Deleted Successfully!');
    }

    public function fakeNotification(Request $request){

        $this->publicFunctions->sendNotification('ilyas_danish@hotmail.com', 'Test subject.', ['content' => '<strong>Hello test</strong>']);
    }
}
