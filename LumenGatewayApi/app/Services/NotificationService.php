<?php

namespace App\Services;

use App\Traits\ConsumesExternalService;

class NotificationService
{
    /**
     * Trait para consumir servicios externos mediante Guzzle
     */
    use ConsumesExternalService;

    /**
     * La URL base para el servicio de notificaciones
     * @var string
     */
    public $baseUri;

    /**
     * El secreto para autorizar peticiones (si se configura)
     * @var string
     */
    public $secret;

    public function __construct()
    {
        // Estos valores vienen del archivo .env que editamos antes
        $this->baseUri = config('services.notifications.base_uri');
        $this->secret = config('services.notifications.secret');
    }

    /**
     * Obtener todas las notificaciones de un usuario desde el microservicio
     */
    public function obtainNotifications($user_id)
    {
        return $this->performRequest('GET', "/notifications/user/{$user_id}");
    }

    /**
     * Crear una nueva notificación mediante el microservicio
     */
    public function createNotification($data)
    {
        return $this->performRequest('POST', '/notifications', $data);
    }

    /**
     * Marcar una notificación como leída
     */
    public function markAsRead($id)
    {
        return $this->performRequest('PUT', "/notifications/{$id}/read");
    }
}