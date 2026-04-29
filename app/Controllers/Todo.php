<?php

namespace App\Controllers;

use App\Models\Todos;

class Todo extends BaseController{
    public function index(){
        //for connect db
        $db = db_connect();
        //for create model
        $model = new Todos($db);
        //for get data from db
        $data = $model->all();
        //for return data to view
        return view('todo', ['todos' => $data]);
        // return view('todo');
    }
//     public function create(){
//     return view('create_todo');
// }

public function store(){
    $db = db_connect();
    $model = new Todos($db);
    $data = [
        'content' => $this->request->getPost('title'),
        'status' => 1
    ];
    $model->create($data);
    // echo "welcome this is todos <br>";
    // echo $this->request->getPost('title');
    return redirect()->to('/todo');
}

// public function edit($id){
//     $db = db_connect();
//     $model = new Todos($db);
//     $d1 = $model->find($id);
//     echo $this->request->getVar('status');
//     echo "hi h";
//    return redirect()->to('/todo')->with('ed', $d1); 
// }

public function update(){
    $db = db_connect();
    $model = new Todos($db);
    $data = [
        'content' => $this->request->getPost('content'),
        'status' => $this->request->getPost('status')
    ];
    $model->update($this->request->getPost('id'), $data);
    // echo $this->request->getVar('content');
    // echo $_POST['content'];
    // echo "hello";
}

public function delete($id){
    $db = db_connect();
    $model = new Todos($db);
    $model->delete($id);
    return redirect()->to('/todo');
}

public function todo1(){
    return view('todo1');
}
}
