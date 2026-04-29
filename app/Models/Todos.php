<?php
namespace App\Models;

//using interface
use CodeIgniter\Database\ConnectionInterface;

class Todos{
    private $db;
    public function __construct(ConnectionInterface &$db){
        $this->db =& $db;
    }

    function all(){
        return $this->db->table('todos')->get()->getResult();
    }




    
    function create($data){
    return $this->db->table('todos')->insert($data);
    }

    function find($id){
        return $this->db->table('todos')->where('id', $id)->get()->getRow();
    }

    function update($id, $data){
        return $this->db->table('todos')->where('id', $id)->update($data);
    }

    function delete($id){
        return $this->db->table('todos')->where('id', $id)->delete();
    }
}

//using model





//using spark migration