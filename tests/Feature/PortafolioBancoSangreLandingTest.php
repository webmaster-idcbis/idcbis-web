<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortafolioBancoSangreLandingTest extends TestCase
{
    /** @test */
    public function landing_de_servicios_bloquea_scripts_externos_y_el_envio_del_formulario(): void
    {
        $path = public_path('landings/portafolio-banco-sangre/index.html');

        $this->assertFileExists($path);

        $html = file_get_contents($path);

        $this->assertStringContainsString("form-action 'none'", $html);
        $this->assertStringContainsString("object-src 'none'", $html);
        $this->assertStringContainsString('const escHtml=', $html);
        $this->assertStringContainsString('referrerpolicy="no-referrer"', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('class="brand" href="/" target="_top"', $html);
        $this->assertStringContainsString('aria-label="Ubicación en el sitio"', $html);
        $this->assertStringContainsString('href="/servicios" target="_top">Servicios</a>', $html);
        $this->assertStringContainsString('aria-current="page">Banco de sangre</span>', $html);
        $this->assertStringNotContainsString('href="#inicio"', $html);
    }

    /** @test */
    public function la_pagina_de_donacion_sigue_en_su_ruta(): void
    {
        $content = require database_path('data/donaciones-content.php');
        $urls = array_column($content[0]['paths'], 'url');

        $this->assertSame('/banco-de-sangre', $urls[0] ?? null);
    }
}
