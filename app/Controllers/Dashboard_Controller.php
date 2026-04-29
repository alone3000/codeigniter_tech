<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard_Controller extends BaseController{

    function index()  {
        return view('Dashboard_View');
    }

}
