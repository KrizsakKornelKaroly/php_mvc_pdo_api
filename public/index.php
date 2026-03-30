<?php
    require_once(__DIR__ . '/../core/Router.php');
    require_once(__DIR__ . '/../app/controllers/UserController.php');

    $router = new Router();
 
    // user routes-ok definiálása
    $router->get('/users', [UserController::class, 'index']);
    $router->get('/users/show/:id', [UserController::class, 'show']);

    $router->get('/users/create', [UserController::class, 'create']);
    $router->post('/users/store', [UserController::class, 'store']);
    
    $router->get('/users/edit/:id', [UserController::class, 'edit']);
    $router->post('/users/update/:id', [UserController::class, 'update']);
    
    $router->get('/users/delete/:id', [UserController::class, 'delete']);
    $router->post('/users/destroy/:id', [UserController::class, 'destroy']);

    
    // aktuális route feldolgozása
    $router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);

?>