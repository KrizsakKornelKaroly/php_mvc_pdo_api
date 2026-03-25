<?php

    require_once(__DIR__.'/../../core/Database.php');

    class BaseModel {
        
        protected $db;
        protected $table;

        public function __construct() {
            $this->db = new Database();
        }

        public function all(){}

        public function find(){}

        public function create(){}

        public function update(){}

        public function delete(){}

    }

?>