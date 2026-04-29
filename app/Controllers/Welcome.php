<?php

namespace App\Controllers;

class Welcome extends BaseController
{
    public function index($name='',$age = 0): string
    {
        $data['name'] = $name;
        $data['age'] = $age;
        $data['session_data'] = session()->get('name');
        return view('hello',$data);
    } 
    
    public function about(): string
    {
        $x = 21;
        return view('about', ['x'=>21]);
    }
}


