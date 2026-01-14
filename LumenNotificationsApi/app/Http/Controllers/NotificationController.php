<?php

namespace App\Http\Controllers;

use App\Notification; // Asegúrate de que tu modelo esté en app/Notification.php
// Si tu modelo está en la carpeta Models, cambia la línea de arriba por: use App\Models\Notification;

use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NotificationController extends Controller
{
    use ApiResponser;

    /**
     * Listar notificaciones de un usuario
     */
    public function index($user_id)
    {
        $notifications = Notification::where('user_id', $user_id)->get();
        return $this->successResponse($notifications);
    }

    /**
     * Crear una nueva notificación
     */
    public function store(Request $request)
    {
        $rules = [
            'user_id' => 'required|integer',
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ];

        $this->validate($request, $rules);

        $notification = Notification::create($request->all());

        return $this->successResponse($notification, Response::HTTP_CREATED);
    }

    /**
     * Marcar como leída (Método PUT)
     */
    public function markAsRead($id)
    {
        // findOrFail lanzará un error 404 automático si el ID no existe
        $notification = Notification::findOrFail($id);

        $notification->read = true;
        $notification->save();

        return $this->successResponse($notification);
    }
}