<?php

$router->get('/', 'controllers/home.php');
$router->get('/listings', 'controllers/listings/index.php');
$router->get('/listings/create', 'controllers/listings/create.php');

// nouveaux liens pour le devoir 
// $router->get('/listings/details','controllers/listings/details.php');
$router->get('/auth/register', 'controllers/auth/register.php');

// add detail route 
$router->get('/listing', 'controllers/listings/show.php');

// add about route
$router->get('/about', 'controllers/about.php');
