<?php


require_once 'app/config/config.php';
require_once 'libs/router/router.php';
require_once 'libs/jwt/jwt.php';
require_once 'libs/jwt/jwt.middleware.php';
require_once 'app/middleware/auth.controller.php';
require_once 'app/middleware/guard.middleware.php';
require_once 'app/controllers/escritores.controller.php';
require_once 'app/controllers/libros.controller.php';

$router = new Router();


$router->addMiddleware(new JWTMiddleware());



$router->addRoute('auth/login', 'POST', 'AuthController', 'login');


$router->addRoute('escritores', 'GET', 'EscritoresController', 'getAll');
$router->addRoute('escritores/orden', 'GET', 'EscritoresController', 'getAllBy');
$router->addRoute('escritores/:id', 'GET', 'EscritoresController', 'get');

$router->addRoute('libros', 'GET', 'LibrosController', 'getAll');
$router->addRoute('libros/:id', 'GET', 'LibrosController', 'get');



$router->addMiddleware(new GuardMiddleware());


$router->addRoute('escritores', 'POST', 'EscritoresController', 'insert');
$router->addRoute('escritores/:id', 'PUT', 'EscritoresController', 'update');
$router->addRoute('escritores/:id', 'DELETE', 'EscritoresController', 'delete');


$router->addRoute('libros', 'POST', 'LibrosController', 'insert');
$router->addRoute('libros/:id', 'PUT', 'LibrosController', 'update');
$router->addRoute('libros/:id', 'DELETE', 'LibrosController', 'delete');


$router->route($_GET['resource'] ?? '', $_SERVER['REQUEST_METHOD']);