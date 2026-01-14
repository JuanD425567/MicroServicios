<?php

namespace App\Services;

use App\Traits\ConsumesExternalService;

class NotificationService
{
    use ConsumesExternalService;

    /**
     * La URL base del servicio de notificaciones
     * @var string
     */
    public $baseUri;

    /**
     * El secreto para la autenticación (si aplica)
     * @var string
     */
    public $secret;

    public function __construct()
    {
        $this->baseUri = config('services.notifications.base_uri');
        $this->secret = config('services.notifications.secret');
    }

    /**
     * Obtener notificaciones de un usuario
     */
    public function obtainNotifications($user_id)
    {
        return $this->performRequest('GET', "/notifications/user/{$user_id}");
    }

    /**
     * Crear una notificación
     */
    public function createNotification($data)
    {
        return $this->performRequest('POST', '/notifications', $data);
    }

    /**
     * Marcar una notificación como leída (PUT)
     * Este es el método nuevo que te faltaba
     */
    public function markAsRead($id)
    {
        return $this->performRequest('PUT', "/notifications/{$id}/read");
    }
}