<?php 

    require_once(__DIR__ . '/../../core/Database.php');

    class BaseModel {

        protected $db;
        protected $table;

        public function __construct()
        {
            $this->db = new Database();
        }

        public function all(){
            $sql = "SELECT * FROM $this->table";
            return $this->db->query($sql)->fetchAll();
        }

        public function find($id){
            $sql = "SELECT * FROM $this->table WHERE id = $id";
            return $this->db->query($sql)->fetch();
        }

        public function create($data){
            $columns = implode(", ", array_keys($data));
            $values = "'" . implode("', '", array_values($data)). "'";
            $sql = "INSERT INTO $this->table ($columns) VALUES ($values)";
            $this->db->query($sql);
        }

        public function update($id, $data){
            $setClause = implode(", ", array_map(function($key, $value){
                return "$key = '$value'";
            }, array_keys($data), array_values($data)));
            $sql = "UPDATE $this->table SET $setClause WHERE id = $id";
            $this->db->query($sql);
        }

        public function delete($id){
            $sql = "DELETE FROM $this->table WHERE id = $id";
            $this->db->query($sql);
        }
        
    }

?>