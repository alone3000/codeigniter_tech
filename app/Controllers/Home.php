<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data['title'] = 'sanjeev';
        return view('welcome_message',$data); 
        
    }
}
