<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// Rutas del servicio de notificaciones
$router->get('/notifications/user/{user_id}', 'NotificationController@index');
$router->post('/notifications', 'NotificationController@store');

// ESTA ES LA QUE FALTA:
$router->put('/notifications/{id}/read', 'NotificationController@markAsRead');