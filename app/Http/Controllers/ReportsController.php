<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use App\Models\Feedback;
use App\Models\Inspections;
use App\Models\QualityAlerts;
use App\Models\Statuses;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\InspectionSectionsMeta;
use App\Models\Products;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
class ReportsController extends Controller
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
            $startDate = $request->input('start_date', Carbon::now()->startOfMonth());
            $endDate = $request->input('end_date', Carbon::now()->endOfMonth());
            $dateRange = $request->input('date_range', 'monthly');

            if(empty($startDate)){
                $startDate = Carbon::now()->startOfMonth();
            }
            if(empty($endDate)){
                $endDate = Carbon::now()->endOfMonth();
            }

            // Adjust the start and end dates based on the selected date range
            if ($dateRange === 'weekly') {
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
            } elseif ($dateRange === 'monthly') {
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
            }elseif ($dateRange === 'quarterly') {
                $startDate = Carbon::now()->startOfQuarter();
                $endDate = Carbon::now()->endOfQuarter();
            } elseif ($dateRange === 'yearly') {
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
            }


            // Types:  1 = Feedback, 2 = RMA, 3 = Support

            // Feedback Tickets
            $type = 1;
            $feedbackByCategory = $this->getByCategory($startDate, $endDate, $type);
            $feedbackByStatus = $this->getByStatus($startDate, $endDate, $type);

            // RMA Tickets
            $type = 2;
            $rmaByCategory = $this->getByCategory($startDate, $endDate, $type);
            $rmaByStatus = $this->getByStatus($startDate, $endDate, $type);

            // Support Tickets
            $type = 3;
            $supportByCategory = $this->getByCategory($startDate, $endDate, $type);
            $supportByStatus = $this->getByStatus($startDate, $endDate, $type);

            return view('reports.index', compact(
                'feedbackByCategory',
                'feedbackByStatus',
                'rmaByCategory',
                'rmaByStatus',
                'supportByCategory',
                'supportByStatus',
                'startDate',
                'endDate',
                'dateRange'
            ));

        }else{
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }
    }

    private function getByCategory($startDate, $endDate, $type = 1)
    {
        return Feedback::select('categories.name as name', DB::raw('COUNT(*) as count'))
            ->join('categories', 'feedback.category_id', '=', 'categories.id')
            ->whereBetween('feedback.created_at', [$startDate, $endDate])
            ->where('feedback.type', $type) // 1 = Feedback, 2 = RMA, 3 = Support
            ->groupBy('categories.name')
            ->orderBy('categories.name')
            ->get();
    }

    private function getByStatus($startDate, $endDate, $type = 1)
    {
        return Feedback::select('statuses.name as name',  DB::raw('COUNT(*) as count'))
            ->join('statuses', 'feedback.status_id', '=', 'statuses.id')
            ->whereBetween('feedback.created_at', [$startDate, $endDate])
            ->where('feedback.type', $type)
            ->groupBy('statuses.name')
            ->orderBy('statuses.order')
            ->get();
    }

    private function getAlertsInProgress($endDate)
    {
        return QualityAlerts::select('quality_alert_types.name as category_name', DB::raw('COUNT(*) as count'))
            ->join('quality_alert_types', 'quality_alerts.type_id', '=', 'quality_alert_types.id')
            ->join('statuses', 'quality_alerts.status_id', '=', 'statuses.id')
            ->where('statuses.name', 'like', "%Progress%")
            ->whereDate('quality_alerts.created_at', '<=', $endDate)
            ->groupBy('quality_alert_types.name')
            ->get();
    }

    public function generatePDF(Request $request)
    {
        if($this->isAuth && $this->publicFunctions->isAdminAuthentic($request)) {
            $startDate = $request->input('start_date', Carbon::now()->startOfMonth());
            $endDate = $request->input('end_date', Carbon::now()->endOfMonth());
            $dateRange = $request->input('date_range', 'monthly');

            if(empty($startDate)){
                $startDate = Carbon::now()->startOfMonth();
            }
            if(empty($endDate)){
                $endDate = Carbon::now()->endOfMonth();
            }

            // Adjust the start and end dates based on the selected date range
            if ($dateRange === 'weekly') {
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
            } elseif ($dateRange === 'monthly') {
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
            }elseif ($dateRange === 'quarterly') {
                $startDate = Carbon::now()->startOfQuarter();
                $endDate = Carbon::now()->endOfQuarter();
            } elseif ($dateRange === 'yearly') {
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
            }

            // Types:  1 = Feedback, 2 = RMA, 3 = Support

            // Feedback Tickets
            $type = 1;
            $feedbackByCategory = $this->getByCategory($startDate, $endDate, $type);
            $feedbackByStatus = $this->getByStatus($startDate, $endDate, $type);

            // RMA Tickets
            $type = 2;
            $rmaByCategory = $this->getByCategory($startDate, $endDate, $type);
            $rmaByStatus = $this->getByStatus($startDate, $endDate, $type);

            // Support Tickets
            $type = 3;
            $supportByCategory = $this->getByCategory($startDate, $endDate, $type);
            $supportByStatus = $this->getByStatus($startDate, $endDate, $type);

            $pdf = PDF::loadView('reports.show', compact(
                'feedbackByCategory',
                'feedbackByStatus',
                'rmaByCategory',
                'rmaByStatus',
                'supportByCategory',
                'supportByStatus',
                'startDate',
                'endDate',
                'dateRange'
            ));
            // Pass data to the Blade view
            return View('reports.show',
                compact(
                    'feedbackByCategory',
                    'feedbackByStatus',
                    'rmaByCategory',
                    'rmaByStatus',
                    'supportByCategory',
                    'supportByStatus',
                    'startDate',
                    'endDate',
                    'dateRange'
                )
            );

            // Generate PDF and output to browser
            return $pdf->download('report-' . date('Y-m-d') . '.pdf');
        }else{
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }

    }
}
