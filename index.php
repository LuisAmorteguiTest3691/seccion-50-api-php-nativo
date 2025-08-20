<?php

require_once 'controllers/RoutesController.php';
require_once 'controllers/ClientsController.php';
require_once 'controllers/CoursController.php';

require_once 'models/CoursesModel.php';
require_once 'models/ClientModel.php';

$routes = new RoutesController();
$routes->routesController();
