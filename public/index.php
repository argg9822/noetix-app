<?php

require __DIR__ . '/../framework/Database.php';
$db = new Database();

require __DIR__ . '/../framework/Validator.php';

require __DIR__ . '/../framework/Router.php';

$router = new Router();
$router->run();
