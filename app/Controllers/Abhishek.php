<?php

namespace App\Controllers;

class Abhishek extends BaseController
{
    public function adnan(): string
    {  
        return view('gopal');
    } 
    public function kunal($data ,$x,$y): string
    { 
        return view('gopal',['mydata'=>$data,'x'=>$x,'y'=>$y]);
    } 

    


   
}


