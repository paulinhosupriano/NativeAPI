<?php
require_once 'config.php';
require_once 'jwt.php';
require_once 'app/vendor/autoload.php';

use CoffeeCode\Router\Router;
use Middleware\JWTMiddleware;

$router = new Router(BASE_URI);

$router->namespace("Controller");
$router->get("/", function () {
    http_response_code(200);
    echo json_encode(['status' => 200, 'message' => 'api instalada com sucesso.']);
});

$router->group('api/auth');
$router->post("/login", "Auth\LoginController:login");
$router->post("/refresh", "Auth\LoginController:login");
$router->post("/logout", "Auth\LoginController:login");
$router->post("/me", "Auth\LoginController:login");

$router->namespace('Controller');
$router->group('painel');
$router->post('/', 'DashboardController:index', 'dash.home', JWTMiddleware::class);

$router->group("error");
$router->get("/{errcode}", "ErrorController:notFound");

$router->dispatch();
if ($router->error()) {
    $router->redirect("/error/{$router->error()}");
}
