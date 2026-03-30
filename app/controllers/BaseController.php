<?php

    class BaseController {

        public function __construct()
        {
            // konstruktor logika, pl. közös modellek betöltése
        }

        public function render($model, $view, $data = []){
            require __DIR__ . '/../views/'.$model. '/' . $view . '.php';
        }

        public function redirect($path){
            header('Location: '.$path);
            exit();
        }

    }
?>