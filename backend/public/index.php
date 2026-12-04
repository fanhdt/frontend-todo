<?php
// Front controller: semua request masuk lewat file ini
ini_set('display_errors', '0');

require __DIR__ . '/../config/config.php';

spl_autoload_register(function (string $class) {
    foreach (['Core', 'Controllers', 'Models'] as $folder) {
        $file = __DIR__ . "/../app/$folder/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

set_exception_handler(function (Throwable $e) {
    error_log((string) $e);
        Response::json(['message' => $e->getMessage() . ' @ ' . basename($e->getFile()) . ':' . $e->getLine()], 500);
});

Cors::handle();

$router = new Router();
require __DIR__ . '/../routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
