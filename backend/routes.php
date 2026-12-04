<?php
/** @var Router $router */
$router->add('POST', '/api/register', [AuthController::class, 'register']);
$router->add('POST', '/api/login',    [AuthController::class, 'login']);
$router->add('POST', '/api/logout',   [AuthController::class, 'logout']);
$router->add('GET',  '/api/me',       [AuthController::class, 'me']);

$router->add('GET',    '/api/todos',      [TodoController::class, 'index']);
$router->add('POST',   '/api/todos',      [TodoController::class, 'store']);
$router->add('PUT',    '/api/todos/{id}', [TodoController::class, 'update']);
$router->add('DELETE', '/api/todos/{id}', [TodoController::class, 'destroy']);
