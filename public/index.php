<?php
require __DIR__.'/../vendor/autoload.php';
require '../helpers.php';
// require basePath('Framework/Database.php');
// require basePath('Framework/Router.php');

use Framework\Router;

// spl_autoload_register(function($class){
//     $path = basePath('Framework/'.$class.'.php');
//     if(file_exists($path)){
//         require $path;
//     }
// });


// Instantiate router 
$router = new Router();
$routes = require basePath('routes.php');

// Get current URI and HTTP method 
$uri = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
// inspectAndDie($uri);

$method = $_SERVER['REQUEST_METHOD'];

// Route the request 
$router->route($uri,$method);
