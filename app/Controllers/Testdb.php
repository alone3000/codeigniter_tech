<?php
namespace App\Controllers;

use App\Models\User;

class Testdb extends BaseController
{
    public function index()
    {
        $userModel = new User();
        $users = $userModel->findAll();
        return view('users', ['users' => $users]);
    }

    public function view($id = null)
    {
        $userModel = new User();
        $user = $userModel->find($id);
        return view('user', ['user' => $user]);
    }

    public function create()
    {
        return view('create_user');
    }

    public function save()
    {
        $userModel = new User();
        $data = [
            'name' => $this->request->getVar('name'),
            'email' => $this->request->getVar('email'),
        ];
        $userModel->insert($data);
        return redirect()->to('/users');
    }

    public function edit($id = null)
    {
        $userModel = new User();
        $user = $userModel->find($id);
        return view('edit_user', ['user' => $user]);
    }

    public function update($id = null)
    {
        $userModel = new User();
        $data = [
            'name' => $this->request->getVar('name'),
            'email' => $this->request->getVar('email'),
        ];
        $userModel->update($id, $data);
        return redirect()->to('/users');
    }

    public function delete($id = null)
    {
        $userModel = new User();
        $userModel->delete($id);
        return redirect()->to('/users');
    }
}
