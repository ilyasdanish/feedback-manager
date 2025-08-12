<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use App\Models\Feedback;
use App\Models\Inspections;
use App\Models\Labels;
use App\Models\News;
use App\Models\QualityAlerts;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Products;
use Illuminate\Support\Facades\Log;
use App\Http\Middleware\AppAzure;
use Illuminate\Support\Facades\Redirect;
use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;
use Illuminate\Support\Facades\DB;
class HomeController extends Controller
{
    /**
     * @var PublicFunctions
     */
    protected $publicFunctions;
    /**
     * @var false
     */
    protected $isAuth = false;

    public function __construct()
    {
        if(env('ENABLE_USER_AUTH') && env('LIVE_MODE')) {
            $this->middleware('azure');
            $this->isAuth = true;
        }

        $this->publicFunctions = new PublicFunctions();
    }

    public function index(Request $request)
    {

        if($this->isAuth && $this->publicFunctions->isUserAuthentic($request)) {
            $dateRange = $request->input('frequency', '');

            // Types:  1 = Feedback, 2 = RMA, 3 = Support
            // Feedback Tickets
            $type = 1;
            $feedbackReport = $this->publicFunctions->getCurrentUserResources($request, $type) ? $this->getDataForPeriod($request, $dateRange, 'feedback', $type) : false;

            // RMA Tickets
            $type = 2;
            $rmaReport = $this->publicFunctions->getCurrentUserResources($request, $type) ? $this->getDataForPeriod($request, $dateRange, 'feedback', $type) : false;

            // Support Tickets
            $type = 3;
            $supportReport = $this->publicFunctions->getCurrentUserResources($request, $type) ? $this->getDataForPeriod($request, $dateRange, 'feedback', $type) : false;
            $calendarData = $this->getCalendarData($request);


            // News
            $leftSideNews = News::where('location', 'left')->orderBy('created_at', 'desc')->first();
            $rightSideNews = News::where('location', 'right')->orderBy('created_at', 'desc')->get();
            $slider = News::where('location', 'slider')->orderBy('created_at', 'desc')->first();
            $admin = $this->publicFunctions->isAdminAuthentic($request);

            return view('dashboard', compact('admin', 'leftSideNews', 'rightSideNews', 'slider', 'feedbackReport', 'rmaReport', 'supportReport', 'dateRange', 'calendarData'));
        }else{
            echo  $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
    }



    private function getCalendarData(Request $request){
        if($this->publicFunctions->isAdminAuthentic($request)){
            $feedbacks = Feedback::orderBy('created_at', 'asc')->get();
        }else{
            $feedbacks = Feedback::where('user_id', $this->publicFunctions->getCurrentUser($request))->orderBy('created_at', 'asc')->get();
        }

        $data = [];
        foreach ($feedbacks as $feedback){
            $data[] = [
                "title" => $feedback->name,
                "start" => $feedback->created_at,
                "allDay" => true,
                "url" => route('feedback.view', $feedback->id)
            ];
        }

        return $data;
    }

    /**
     * @param Request $request
     * @param $range
     * @param $table
     * @param string $column
     * @return \Illuminate\Support\Collection
     */
    private function getDataForPeriod(Request $request, $range, $table, $type = 1,  $column = 'created_at')
    {
        $endDate = Carbon::now(); // End date is today
        $startDate = Carbon::now()->startOfMonth();
        if(empty($range)){
            $range = 'This Month';
        }
        // Define start date based on the range
        switch ($range) {
            case 'This Month':
                $startDate = Carbon::now()->startOfMonth();
                break;
            case 'Last Month':
                $startDate = Carbon::now()->subMonth()->startOfMonth();
                $endDate = Carbon::now()->subMonth()->endOfMonth();
                break;
            case 'Last 3 Months':
                $startDate = Carbon::now()->subMonths(3)->startOfMonth();
                break;
            case 'Last 6 Months':
                $startDate = Carbon::now()->subMonths(6)->startOfMonth();
                break;
            case 'Last 9 Months':
                $startDate = Carbon::now()->subMonths(9)->startOfMonth();
                break;
            case 'Total':
                $startDate = null;
                break;
            default:
                // Handle other cases or return an error
                break;
        }

        // Fetch data based on the date range and group by days or months
        if ($range === 'This Month' || $range === 'Last Month') {
            return DB::table($table)
                ->select(
                    DB::raw('DATE_FORMAT(' . $column . ', "%Y-%m-%d") as date'),
                    DB::raw('COUNT(*) as total')
                )
                ->whereBetween($column, [$startDate, $endDate])
                ->where('type', $type)
                ->groupBy('date')
                ->orderBy('date')
                ->get();

        }elseif ($range === 'Total') {
            return DB::table($table)
                ->select(
                    DB::raw('DATE_FORMAT(' . $column . ', "%Y-%m") as month'),
                    DB::raw('COUNT(*) as total')
                )
                //->whereBetween($column, [$startDate, $endDate])
                ->where('type', $type)
                ->groupBy('month')
                ->orderBy('month')
                ->get();

        }else{
            return DB::table($table)
                ->select(
                    DB::raw('DATE_FORMAT(' . $column . ', "%Y-%m") as month'),
                    DB::raw('COUNT(*) as total')
                )
                ->whereBetween($column, [$startDate, $endDate])
                ->where('type', $type)
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        }


    }

    public function saveNews(Request $request){
        $id = $request->input('news_id');
        $data = $request->except( 'news_id', '_token');

        $user = $this->publicFunctions->getCurrentUser($request);

        $data['user_id'] = $user->id;
        // Only find the News model once if $id is set (edit mode)
        $news = isset($id) && !empty($id) ? News::find($id) : null;

        if ($request->hasfile('photo')) {
            $files = [];

            // Get existing images if in edit mode
            if ($news) {
                $existingImages = !empty($news->images) ? json_decode($news->images, true) : [];
            } else {
                $existingImages = [];
            }

            // Process new uploaded images
            foreach ($request->file('photo') as $file) {
                $name = $file->getClientOriginalName();
                $file->move(public_path() . '/images/', $name);
                $files[] = $name;
            }

            // Merge existing images with new images
            $allImages = array_merge($existingImages, $files);

            // Update the data array with the new images list
            $data['images'] = json_encode($allImages);
        }

        // Update the existing record or create a new one
        if ($news) {
            $news->update($data);
            return redirect::back()->withSuccess('Updated Successfully!');
        } else {
            News::create($data);
        }

        return redirect()->route("home")->withSuccess('News added successfully!');
    }

    public function deleteNews($id, Request $request){
        News::find($id)->delete();
        return response()->json([
            'success' => true,
        ]);
    }

}
