<?php

require __DIR__ . '/../app/Controllers/CategoryController.php';
require __DIR__ . '/../app/Controllers/HomeController.php';
require __DIR__ . '/../app/Controllers/NoteController.php';
require __DIR__ . '/../app/Controllers/CourseController.php';

$router->get('/',                       [HomeController::class, 'index']);

$router->get('/categories',             [CategoryController::class, 'index']); 
$router->post('/categories/store',      [CategoryController::class, 'store']);
$router->delete('/categories/delete',   [CategoryController::class, 'destroy']);

$router->get('/notes',                  [NoteController::class, 'index']);
$router->get('/notes/create',           [NoteController::class, 'create']);

$router->get('/courses',                [CourseController::class, 'index']);
$router->get('/courses/create',         [CourseController::class, 'create']);
$router->get('/courses/edit',           [CourseController::class, 'edit']);
$router->post('/courses/store',         [CourseController::class, 'store']);
$router->delete('/courses/delete',      [CourseController::class, 'destroy']);