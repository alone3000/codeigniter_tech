<?php

namespace App\Controllers;

class Project extends BaseController
{
    // public function index(): string
    // {
    //     echo view('/components/header');
    //     echo view('home');
    //     echo view('/components/footer');
    //     return ' ';
    // } 
    // public function about(): string
    // {
    //     echo view('/components/header');
    //     echo view('about');
    //     echo view('/components/footer');
    //     return ' ';
    // } 
    // public function services(): string
    // {
    //     echo view('services');
    //     return ' ';
    // } 
     
    public function home()
    {
        $data['title'] = 'home';
        echo view('p_home',$data);
        return ' ';
    }  
    
    public function about(): string
    {
        $data['title'] = 'about';
        echo view('p_about',$data);
        return ' ';
    } 
}
