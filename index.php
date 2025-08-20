<?php

require_once 'controllers/RoutesController.php';
require_once 'controllers/ClientsController.php';
require_once 'controllers/CoursController.php';

require_once 'models/CoursesModel.php';

$routes = new RoutesController();
$routes->routesController();
