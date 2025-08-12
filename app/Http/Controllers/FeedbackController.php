<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use Illuminate\Http\Request;

class FeedbackController extends AbstractCommonController
{


    protected $type = 1; // 1 = Feedback, 2 = RMA, 3 = Support
    protected $type_controller = 'feedback'; // 1 = Feedback, 2 = RMA, 3 = Support
    protected $priorities = false;

}
