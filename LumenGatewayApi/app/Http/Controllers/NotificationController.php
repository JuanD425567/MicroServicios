<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    use ApiResponser;

    /**
     * @var NotificationService
     */
    public $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Listar notificaciones
     */
    public function index($user_id)
    {
        return $this->successResponse($this->notificationService->obtainNotifications($user_id));
    }

    /**
     * Crear notificación
     */
    public function store(Request $request)
    {
        return $this->successResponse($this->notificationService->createNotification($request->all()), Response::HTTP_CREATED);
    }

    /**
     * Marcar como leída
     * Este método conecta la ruta del web.php con el servicio
     */
    public function markAsRead($id)
    {
        return $this->successResponse($this->notificationService->markAsRead($id));
    }
}