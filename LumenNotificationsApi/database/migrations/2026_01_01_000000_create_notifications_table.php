<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned(); // ID del usuario que recibe la notificación
            $table->string('type');                // Ej: 'info', 'order', 'system'
            $table->string('title');               // Título del mensaje
            $table->text('message');               // Contenido de la notificación
            $table->boolean('read')->default(false); // Estado de lectura
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
}