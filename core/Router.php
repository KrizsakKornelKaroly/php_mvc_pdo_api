<?php

    class Router
    {   

        private array $routes = [];


        //Route regisztrálások
        public function get($url, $action) {
            $this->addRoute('GET', $url, $action);
        }

        public function post($url, $action) {
            $this->addRoute('POST', $url, $action);
        }

        public function patch($url, $action) {
            $this->addRoute('PATCH', $url, $action);
        }

        public function delete($url, $action) {
            $this->addRoute('DELETE', $url, $action);
        }

        private function addRoute($method, $url, $action) {
            $this->routes[$method][] = [
                'url' => $url,
                'action' => $action
            ];
        }

        //routes kérés lekérdezése

        public function dispatch($url, $method){
            $url = parse_url($url, PHP_URL_PATH);

            foreach ($this->routes[$method] as $route) {
                // meg kell keresni az illeszkedő routeot a routesben és szétszedni -> controller, action, paraméterekre
                
            }

            return null;
        }

    }


/*
    PATCH -> method
    /users -> controller
    /update -> controller action
    /:id -> paraméter

  GET /users              -> userek listázása
  GET /users/:id          -> adott id-jű user listázása

  GET /users/create       -> user létrehozása űrlap
  POST /users/store       -> új user mentése
  GET /users/edit/:id         -> user szerkesztése űrlap
  PATCH /users/update/:id     -> adott id-jű user módosítása
  GET /users/delete/:id       -> user törlő űrlap
  DELETE /users/destroy/:id   -> adott id-jű user törlése

*/
