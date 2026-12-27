<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvestigacionGestionPagesTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function ctei_content_uses_interactive_ecosystem_page()
    {
        $content = require database_path('data/idcbis-como-actor-ctei-content.php');

        $this->assertCount(1, $content);
        $this->assertSame('idcbis-research-ctei', $content[0]['type'] ?? null);
        $this->assertSame('IDCBIS como actor del Ecosistema CTeI', $content[0]['title'] ?? null);
        $this->assertTrue($content[0]['fullBleed'] ?? false);
    }

    /** @test */
    public function gimttyc_content_uses_interactive_group_page()
    {
        $content = require database_path('data/gimttyc-content.php');

        $this->assertCount(1, $content);
        $this->assertSame('idcbis-research-gimttyc', $content[0]['type'] ?? null);
        $this->assertSame(
            'Grupo de Investigación en Medicina Transfusional, Tisular y Celular (GIMTTyC)',
            $content[0]['title'] ?? null
        );
        $this->assertSame('Radicar proyecto', $content[0]['buttonText'] ?? null);
    }

    /** @test */
    public function consultorias_content_uses_interactive_form_page()
    {
        $content = require database_path('data/consultorias-content.php');

        $this->assertCount(1, $content);
        $this->assertSame('idcbis-research-consultorias', $content[0]['type'] ?? null);
        $this->assertSame('¿Necesitas asesoría especializada?', $content[0]['title'] ?? null);
        $this->assertSame('https://micrositios.avalpaycenter.com/idcbis-ma', $content[0]['paymentsUrl'] ?? null);
    }

    /** @test */
    public function alianzas_content_uses_interactive_map_and_catalog_page()
    {
        $content = require database_path('data/alianzas-y-transferencia-tecnologica-content.php');

        $this->assertCount(1, $content);
        $this->assertSame('idcbis-research-alianzas', $content[0]['type'] ?? null);
        $this->assertSame('Alianzas y Cooperación Estratégica', $content[0]['title'] ?? null);
    }

    /** @test */
    public function gestion_meta_descriptions_respect_seo_limit()
    {
        foreach ([
            'idcbis-como-actor-ctei-meta.php',
            'gimttyc-meta.php',
            'consultorias-meta.php',
            'alianzas-y-transferencia-tecnologica-meta.php',
        ] as $file) {
            $meta = require database_path('data/'.$file);
            $this->assertLessThanOrEqual(160, mb_strlen($meta['meta_description'] ?? ''), $file);
        }
    }

    /** @test */
    public function gestion_seeder_publishes_the_four_pages()
    {
        \App\Models\User::factory()->create();

        $this->seed(\Database\Seeders\InvestigacionGestionPagesSeeder::class);

        foreach ([
            'idcbis-como-actor-ctei' => ['idcbis-research-ctei', 'IDCBIS como actor del Ecosistema CTeI'],
            'gimttyc' => ['idcbis-research-gimttyc', 'Grupo de Investigación en Medicina Transfusional, Tisular y Celular (GIMTTyC)'],
            'consultorias' => ['idcbis-research-consultorias', '¿Necesitas asesoría especializada?'],
            'alianzas-y-transferencia-tecnologica' => ['idcbis-research-alianzas', 'Alianzas y Cooperación Estratégica'],
        ] as $slug => [$type, $title]) {
            $this->assertDatabaseHas('pages', [
                'slug' => $slug,
                'status' => 'published',
            ]);

            $page = \App\Models\Page::where('slug', $slug)->first();
            $this->assertSame($type, $page->content[0]['type'] ?? null);
            $this->assertSame($title, $page->content[0]['title'] ?? null);
        }
    }

    /** @test */
    public function radicar_proyecto_appears_only_on_gimttyc()
    {
        $gimttyc = json_encode(require database_path('data/gimttyc-content.php'), JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('Radicar proyecto', $gimttyc);

        foreach ([
            'idcbis-como-actor-ctei-content.php',
            'consultorias-content.php',
            'alianzas-y-transferencia-tecnologica-content.php',
            'formacion-y-entrenamiento-content.php',
        ] as $file) {
            $json = json_encode(require database_path('data/'.$file), JSON_UNESCAPED_UNICODE);
            $this->assertStringNotContainsString('Radicar proyecto', $json, $file);
        }
    }

    /** @test */
    public function interactive_research_components_exist()
    {
        $this->assertFileExists(resource_path('js/components/elements/idcbis/IdcbisResearchCteiElement.vue'));
        $this->assertFileExists(resource_path('js/components/elements/idcbis/IdcbisResearchGimttycElement.vue'));
        $this->assertFileExists(resource_path('js/components/elements/idcbis/IdcbisResearchConsultoriasElement.vue'));
        $this->assertFileExists(resource_path('js/components/elements/idcbis/IdcbisResearchAlianzasElement.vue'));
        $this->assertFileExists(resource_path('js/components/research/ResearchRequestModal.vue'));

        $ctei = file_get_contents(resource_path('js/components/elements/idcbis/IdcbisResearchCteiElement.vue'));
        $this->assertStringContainsString('Todo el esquema', $ctei);
        $this->assertStringContainsString('Articularse con nosotros', $ctei);
        $this->assertStringContainsString('Aquí está el IDCBIS', $ctei);

        $alianzas = file_get_contents(resource_path('js/components/elements/idcbis/IdcbisResearchAlianzasElement.vue'));
        $this->assertStringContainsString('Todos (9)', $alianzas);
        $this->assertStringContainsString('Tecnologías disponibles (11)', $alianzas);
        $this->assertStringContainsString('INICIO · LABORATORIO', $alianzas);
        $this->assertStringContainsString('Terapia CAR-T', $alianzas);

        $consultorias = file_get_contents(resource_path('js/components/elements/idcbis/IdcbisResearchConsultoriasElement.vue'));
        $this->assertStringContainsString('maxlength="500"', $consultorias);
        $this->assertStringContainsString('Ley 1581 de 2012', $consultorias);
        $this->assertStringContainsString('Institución u organización', $consultorias);
    }
}
