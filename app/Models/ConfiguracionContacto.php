<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracionContacto extends Model
{
    protected $table = 'configuracion_contactos';

    protected $fillable = [
        'whatsapp',
        'telefono',
        'facebook_url',
        'instagram_url',
        'tiktok_url',
        'youtube_url',
        'mensaje_whatsapp',
        'whatsapp_activo',
        'telefono_activo',
        'facebook_activo',
        'instagram_activo',
        'tiktok_activo',
        'youtube_activo',
    ];

    protected function casts(): array
    {
        return [
            'whatsapp_activo' => 'boolean',
            'telefono_activo' => 'boolean',
            'facebook_activo' => 'boolean',
            'instagram_activo' => 'boolean',
            'tiktok_activo' => 'boolean',
            'youtube_activo' => 'boolean',
        ];
    }
}