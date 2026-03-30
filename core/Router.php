<?php

    class Router {
        
        private array $routes = [];

        // Route regisztrálások 

        public function get($url, $action){
            $this->addRoute('GET', $url, $action);
        }

        public function post($url, $action, ){
            $this->addRoute('POST', $url, $action);
        }

        public function patch($url, $action){
            $this->addRoute('PATCH', $url, $action);
        }

        public function delete($url, $action){
            $this->addRoute('DELETE', $url, $action);
        }

        // route hozzáadása a routes tömbhöz

        private function addRoute($method, $url, $action){
            $this->routes[$method][] = [
                'url' => $url,
                'action' => $action
            ];
        }

        // route kérés lekezelése

        public function dispatch($url, $method){
            $basepath = '/php_mvc_pdo_api/public';

            $url = str_replace($basepath, '', $url);

            // URL megtisztítása: csak az útvonal rész kell, query nélkül
            $url = parse_url($url, PHP_URL_PATH);

            // Egységesítés: a végéről levesszük a perjelet, de az üres maradjon "/"
            $url = rtrim($url, '/') ?: '/';

            // Az adott HTTP metódushoz tartozó route-ok listája
            $routesForMethod = $this->routes[$method] ?? [];

            foreach($routesForMethod as $route){
                // A route URL-jének egységesítése
               // $routeUrl = rtrim($route['url'], '/') ?: '/';
                $routeUrl = $route['url'];
                // route minta regexre alakítása (pl. /users/:id -> /users/([^/]+))
                $pattern = preg_replace('#:([\w]+)#', '([^/]+)', $routeUrl);
                // Regex határolók és teljes egyezés kikényszerítése
                $pattern = '#^' . $pattern . '$#';

                // Ellenőrizzük, hogy az aktuális URL illeszkedik-e a route mintára
                if (preg_match($pattern, $url, $matches)) {
                    // Az első elem a teljes egyezés, ezt eldobjuk, a többi a paraméter
                    array_shift($matches);

                    // A route-hoz tartozó action (kontroller vagy callback)
                    $action = $route['action'];

                    // Kontrolleres route: [ControllerClass, 'method']
                    if (is_array($action)) {
                        $controllerClass = $action[0];
                        $controllerMethod = $action[1];
                        $controller = new $controllerClass();
                        // Paraméterek átadása a kontroller metódusnak
                        call_user_func_array([$controller, $controllerMethod], $matches);
                        return;
                    }

                    // Callback-es route: névtelen függvény vagy callable
                    if (is_callable($action)) {
                        // Paraméterek átadása a callbacknek
                        call_user_func_array($action, $matches);
                        return;
                    }
                }
            }

            // Ha nincs egyező route, 404 válasz
            http_response_code(404);
            $viewPath = __DIR__ . '/../app/views/errors/404.php';
            if (is_file($viewPath)) {
                // Egyedi 404 nézet, ha létezik
                require $viewPath;
                return;
            }

            // Fallback szöveges 404
            echo '404 Not Found';
        }

    }

    /*

        PATCH -> method
        /users  -> controller
        /update -> controller action
        /:id  -> param


        GET /users          ->  user-ek listázása 
        GET /users/:id      ->  megadott id-jű user listázása
        
        GET /users/create   ->  user létrehozó űrlap
        POST /users/store   ->  új user tárolása

        GET /users/edit/:id         -> user módosító űrlap
        PATCH /users/update/:id     -> user módosítása

        GET /users/delete/:id       -> user törlő űrlap
        DELETE /users/destroy/:id   -> user törlése

    */


?>
