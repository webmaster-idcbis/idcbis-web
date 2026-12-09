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
        $grid = collect($content)->firstWhere('type', 'idcbis-services');
        $labels = array_column($grid['cards'] ?? [], 'title');

        $this->assertSame('hero', $content[0]['type'] ?? null);
        $this->assertSame('Nuestras', $grid['sectionTitle'] ?? null);
        $this->assertSame('líneas', $grid['sectionHighlight'] ?? null);
        $this->assertSame([
            'UIT',
            'Innovación biofarmacéutica',
            'Inmunoterapias avanzadas',
            'Banco de sangre de cordón umbilical',
            'Neurociencias',
            'Innovación en tejidos humanos',
            'Investigación clínica y asuntos regulatorios',
        ], $labels);
        $this->assertSame('/investigacion-ingenieria-tisular', $grid['cards'][0]['url'] ?? null);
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
        $this->assertSame('idcbis-services', $page->content[1]['type'] ?? null);
        $this->assertCount(7, $page->content[1]['cards'] ?? []);
    }
}
