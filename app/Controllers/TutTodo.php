<?php
namespace App\Controllers;

use App\Models\tutTodoModel;

class TutTodo extends BaseController
{
    // private $session;
    public function __construct()
    {
        $this->session = session();

    }

    public function index()
    {
        $dbs = db_connect();

        $model = new tutTodoModel($dbs);

        $data = $model->all();

        $this->session->set('name', 'John Doe');
        return view('tutTodo',['todos'=>$data]);

    }

    public function sform(){
        return view('tutAdd',['username'=>$this->session->get('name')]);
    }

    public function create(){
        $dbs = db_connect();

        $model = new tutTodoModel($dbs);

        $data = [
            'content' => $this->request->getPost('title'),
            'status' => 0
        ];

        $model->insert($data);

        return redirect()->to(base_url('tutTodo'));
    }

    public function delete($id){
        $dbs = db_connect();

        $model = new tutTodoModel($dbs);

        $model->delete($id);

        // echo "<script> alert('Record deleted successfully');</script>";
        return redirect()->to(base_url('tutTodo'));
    }

    public function edit($id){
            $dbs = db_connect();
    
            $model = new tutTodoModel($dbs);
    
            $data = $model->all();
    
            return view('tutEdit',['todos'=>$data,'id'=>$id]);

    }

    public function update($id){
        $dbs = db_connect();

        $model = new tutTodoModel($dbs);

        $data = [
            'content' => $this->request->getPost('title'),
            'status' => 0
        ];

        $model->update($id,$data);

        return redirect()->to(base_url('tutTodo'));
    }
}