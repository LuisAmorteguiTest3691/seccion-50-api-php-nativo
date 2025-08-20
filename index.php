<?php

require_once 'controllers/RoutesController.php';
require_once 'controllers/ClientsController.php';
require_once 'controllers/CoursController.php';

$routes = new RoutesController();
$routes->routesController();
