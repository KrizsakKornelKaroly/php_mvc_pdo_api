<?php


    require_once(__DIR__.'/../models/User.php');

    class UserController{
        private $userModel;

        public function __construct() {
            //user model példányosítása
            $this->userModel = new User();
        }

        
        //felh. listázása
        public function index(){}

        //egy felh. megjelenítése
        public function show($id){}

        //új felh. űrlap
        public function create(){}

        //új felh. hozzáadása
        public function store(){}

        //felh. módosítása űrlap
        public function edit($id){}

        //felh. módosítása
        public function update($id){}

        //felh. törlése űrlap
        public function delete($id){}

        //felh. törlése
        public function destroy($id){}

    }

?>
