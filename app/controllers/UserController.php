<?php

    require_once(__DIR__ . '/../models/User.php');
    require_once(__DIR__ . '/BaseController.php');

    class UserController extends BaseController {

        private $userModel;
        private $redirectPath = '/php_mvc_pdo_api/public/users';

        public function __construct()
        {
            // user modell példányosítása
            $this->userModel = new User();
        }

        // felhasználók listázása
        public function index(){
                $users = $this->userModel->all();
                $this->render('users', 'index', $users);
        }

        // egy felhasználó listázása
        public function show($id){
                $user = $this->userModel->find($id);
                $this->render('users', 'show', $user);  
        }

        // új felhasználó űrlap
        public function create(){
            $this->render('users', 'create'); 
        } 

        // új felhasználó hozzáadása
        public function store(){
            $data = [
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'password' => sha1($_POST['password'])
            ];
            // validáció, hibakezelés, stb. itt jöhetne
            $this->userModel->create($data);
            $this->redirect($this->redirectPath);       
        }

        // felhasználó módosítása űrlap
        public function edit($id){
            $user = $this->userModel->find($id);
            $this->render('users', 'edit', $user);
        }

        // felhasználó módosítása
        public function update($id){
            if($_POST['password'] !== $_POST['passwordAgain']){
                // jelszavak nem egyeznek, hibaüzenet megjelenítése, stb.
                $this->redirect($this->redirectPath . '/edit/' . $id);
                return;
            }

            $data = [
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'password' => sha1($_POST['password'])
            ];
            // validáció, hibakezelés, stb. itt jöhetne
            $this->userModel->update($id, $data);
            $this->redirect($this->redirectPath);
        }

        // felhasználó törlése űrlap
        public function delete($id){
            $user = $this->userModel->find($id);
            $this->render('users', 'delete', $user);
        }

        // felhasználó törlése
        public function destroy($id){
            $this->userModel->delete($id);
            $this->redirect($this->redirectPath);
        }

    }

?>