<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LineasDeInvestigacionPageTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function lineas_content_lists_the_seven_research_lines()
    {
        $content = require database_path('data/lineas-de-investigacion-content.php');
        $grid = collect($content)->firstWhere('type', 'idcbis-links');
        $labels = array_column($grid['links'] ?? [], 'label');

        $this->assertSame('hero', $content[0]['type'] ?? null);
        $this->assertSame('media', $grid['layout'] ?? null);
        $this->assertSame('Líneas de', $grid['sectionTitle'] ?? null);
        $this->assertSame('investigación', $grid['sectionHighlight'] ?? null);
        $this->assertSame([
            'UIT',
            'Innovación biofarmacéutica',
            'Inmunoterapias avanzadas',
            'Banco de sangre de cordón umbilical',
            'Neurociencias',
            'Innovación en tejidos humanos',
            'Investigación clínica y asuntos regulatorios',
        ], $labels);
        $this->assertSame('/investigacion-ingenieria-tisular', $grid['links'][0]['url'] ?? null);
        $this->assertNotEmpty($grid['links'][0]['image'] ?? null);
    }

    /** @test */
    public function lineas_meta_description_respects_seo_limit()
    {
        $meta = require database_path('data/lineas-de-investigacion-meta.php');

        $this->assertLessThanOrEqual(160, mb_strlen($meta['meta_description'] ?? ''));
    }

    /** @test */
    public function lineas_seeder_creates_cms_pages()
    {
        \App\Models\User::factory()->create();

        $this->seed(\Database\Seeders\LineasDeInvestigacionPageSeeder::class);

        $this->assertDatabaseHas('pages', [
            'slug' => 'lineas-de-investigacion',
            'status' => 'published',
        ]);

        $page = \App\Models\Page::where('slug', 'lineas-de-investigacion')->first();
        $this->assertSame('idcbis-links', $page->content[1]['type'] ?? null);
        $this->assertSame('media', $page->content[1]['layout'] ?? null);
        $this->assertCount(7, $page->content[1]['links'] ?? []);
    }

    /** @test */
    public function each_research_line_uses_the_same_section_order()
    {
        $files = [
            'investigacion-ingenieria-tisular-content.php',
            'innovacion-biofarmaceutica-content.php',
            'investigacion-inmunoterapia-content.php',
            'banco-publico-sangre-cordon-umbilical-content.php',
            'investigacion-neurociencias-content.php',
            'innovacion-en-tejidos-humanos-content.php',
            'investigacion-clinica-asuntos-regulatorios-content.php',
        ];

        foreach ($files as $file) {
            $content = require database_path('data/'.$file);
            $this->assertSame('carousel', $content[0]['type'] ?? null, $file);
            $this->assertNotContains('idcbis-anchor-nav', array_column($content, 'type'), $file);
            $this->assertSame([
                'Información general',
                'Integrantes',
                'Proyectos',
                'Publicaciones',
                'Tesis',
            ], [
                $content[1]['title'] ?? null,
                $content[2]['sectionTitle'] ?? null,
                $content[3]['sectionTitle'] ?? null,
                $content[4]['title'] ?? null,
                $content[5]['title'] ?? null,
            ], $file);
            $this->assertSame('informacion', $content[1]['anchorId'] ?? null, $file);
            $this->assertSame('integrantes', $content[2]['anchorId'] ?? null, $file);
            $this->assertSame('proyectos', $content[3]['anchorId'] ?? null, $file);
            $this->assertSame('publicaciones', $content[4]['anchorId'] ?? null, $file);
            $this->assertSame('tesis', $content[5]['anchorId'] ?? null, $file);
        }
    }
}
