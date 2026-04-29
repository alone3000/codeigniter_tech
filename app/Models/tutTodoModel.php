<?php 

namespace App\Models;

use CodeIgniter\Database\ConnectionInterface;

class tutTodoModel{
    private $db;
    public function __construct(ConnectionInterface &$db){
        $this->db =& $db;
    }

    function all(){
        return $this->db->table('todos')->get()->getResult();
    }

    function insert($data){
        $this->db->table('todos')->insert($data);
    }

    function delete($id){
        $this->db->table('todos')->delete(['id'=>$id]);
    }

    function update($id,$data){
        $this->db->table('todos')->update($data,['id'=>$id]);
    }
}