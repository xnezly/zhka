<?php

use DI\Container;
use Slim\Factory\AppFactory;
use Slim\Routing\RouteCollectorProxy;
use Slim\Views\PhpRenderer;
use Src\Controllers\ApartmentController;

require __DIR__ . '/vendor/autoload.php';

$container = new Container();
AppFactory::setContainer($container);
$app = AppFactory::create();

$container->set(PhpRenderer::class, function () {
    return new PhpRenderer(__DIR__ . '/templates');
});

ORM::configure('mysql:host=database;dbname=docker');
ORM::configure('username', 'root');
ORM::configure('password', 'tiger');

$app->group('/apartments', function ($app) {
    $app->get('', [ApartmentController::class, 'index']);
    $app->get('/filter', [ApartmentController::class, 'filter']);
    $app->get('/search', [ApartmentController::class, 'search']);
});
$app->run();