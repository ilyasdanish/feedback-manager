<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use Illuminate\Http\Request;

class RmaController extends AbstractCommonController
{


    protected $type = 2; // 1 = Feedback, 2 = RMA, 3 = Support
    protected $type_controller = 'rma'; // 1 = Feedback, 2 = RMA, 3 = Support

    protected $priorities = false;

}
