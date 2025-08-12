<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use Illuminate\Http\Request;

class SupportController extends AbstractCommonController
{


    protected $type = 3; // 1 = Feedback, 2 = RMA, 3 = Support
    protected $type_controller = 'support'; // 1 = Feedback, 2 = RMA, 3 = Support

    protected $priorities = ['Low' => '#51a0c2', 'Moderate' => '#593cc1', 'High' => '#c28135', 'Urgent' => '#ae302e'];


}
