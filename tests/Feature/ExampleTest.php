<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_la_pagina_inicial_redirige_al_catalogo(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('catalogo'));
    }

    public function test_el_catalogo_es_accesible(): void
    {
        $response = $this->get('/catalogo');

        $response->assertOk();
    }
}