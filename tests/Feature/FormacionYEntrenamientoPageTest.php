<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormacionYEntrenamientoPageTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function formacion_content_has_modalities_scenarios_innovatour_and_payments()
    {
        $content = require database_path('data/formacion-y-entrenamiento-content.php');
        $types = array_column($content, 'type');

        $this->assertSame('hero', $content[0]['type'] ?? null);
        $this->assertSame('Formación y Entrenamiento Científico', $content[0]['title'] ?? null);
        $this->assertSame('Solicitar pasantía o estancia', $content[0]['buttonText'] ?? null);
        $this->assertContains('idcbis-links', $types);
        $this->assertContains('idcbis-about', $types);
        $this->assertContains('cta-banner', $types);

        $modalities = collect($content)->firstWhere('id', 'for_modalidades')['links'] ?? [];
        $this->assertCount(3, $modalities);
        $this->assertSame('Prácticas y Rotaciones Clínicas (Docencia-Servicio)', $modalities[0]['label'] ?? null);
        $this->assertSame('Pasantías Nacionales e Internacionales', $modalities[1]['label'] ?? null);
        $this->assertSame('Estancias de Investigación y Posdoctorales', $modalities[2]['label'] ?? null);

        $escenarios = collect($content)->firstWhere('id', 'for_escenarios');
        $this->assertSame('media', $escenarios['layout'] ?? null);
        $scenarios = $escenarios['links'] ?? [];
        $this->assertCount(9, $scenarios);
        $this->assertSame([
            'Banco Distrital de Sangre y Aféresis',
            'Laboratorio de Inmunohematología Avanzada',
            'Banco Distrital de Tejidos Humanos',
            'Banco Público de Sangre de Cordón Umbilical',
            'Laboratorio de Inmunogenética y Tipificación HLA',
            'Unidad de Terapias Avanzadas (GMP)',
            'Unidad de Ingeniería Tisular y Medicina Regenerativa',
            'Plataforma de Ciencias Ómicas y Bioinformática',
            'Gestión Científica, Innovación y Apropiación Social',
        ], array_column($scenarios, 'label'));

        foreach ($scenarios as $card) {
            $this->assertSame('/img/formacion/espacio.svg?v=2', $card['image'] ?? null);
            $this->assertNotSame('', trim($card['imageAlt'] ?? ''));
        }

        $innova = collect($content)->firstWhere('id', 'for_innovatour');
        $this->assertSame('Programa InnovaTour IDCBIS', $innova['title'] ?? null);
        $this->assertSame('/img/formacion/espacio.svg?v=2', $innova['image'] ?? null);
        $this->assertSame('mailto:gestiondelainvestigacion@idcbis.org.co', $innova['buttonUrl'] ?? null);

        $pagos = collect($content)->firstWhere('id', 'for_pagos');
        $this->assertSame('Pagos en Línea · Formación', $pagos['title'] ?? null);
        $this->assertSame('/img/formacion/espacio.svg?v=2', $pagos['image'] ?? null);
        $this->assertSame('https://micrositios.avalpaycenter.com/idcbis-ma', $pagos['buttonUrl'] ?? null);

        $contacto = collect($content)->firstWhere('id', 'for_contacto');
        $this->assertStringContainsString('pasantías, prácticas formativas o estancias de investigación', $contacto['subtitle'] ?? '');
        $this->assertStringNotContainsString('proyectos, convenios', $contacto['subtitle'] ?? '');
    }

    /** @test */
    public function formacion_meta_description_respects_seo_limit()
    {
        $meta = require database_path('data/formacion-y-entrenamiento-meta.php');

        $this->assertLessThanOrEqual(160, mb_strlen($meta['meta_description'] ?? ''));
    }

    /** @test */
    public function formacion_seeder_creates_cms_page()
    {
        \App\Models\User::factory()->create();

        $this->seed(\Database\Seeders\FormacionYEntrenamientoPageSeeder::class);

        $this->assertDatabaseHas('pages', [
            'slug' => 'formacion-y-entrenamiento',
            'status' => 'published',
        ]);

        $page = \App\Models\Page::where('slug', 'formacion-y-entrenamiento')->first();
        $this->assertSame('hero', $page->content[0]['type'] ?? null);
        $this->assertSame('Formación y Entrenamiento Científico', $page->content[0]['title'] ?? null);
        $this->assertCount(9, collect($page->content)->firstWhere('id', 'for_escenarios')['links'] ?? []);
    }
}
