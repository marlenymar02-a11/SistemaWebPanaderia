<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracion_contactos', function (Blueprint $table) {
            $table->id();
            $table->string('whatsapp', 30)->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('mensaje_whatsapp', 500)->nullable();

            $table->boolean('whatsapp_activo')->default(false);
            $table->boolean('telefono_activo')->default(false);
            $table->boolean('facebook_activo')->default(false);
            $table->boolean('instagram_activo')->default(false);
            $table->boolean('tiktok_activo')->default(false);
            $table->boolean('youtube_activo')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion_contactos');
    }
};