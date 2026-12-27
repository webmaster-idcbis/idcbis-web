<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvestigacionPagesTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function hub_content_has_hero_stats_lines_and_cta()
    {
        $content = require database_path('data/investigacion-content.php');
        $types = array_column($content, 'type');

        $this->assertSame('hero', $content[0]['type'] ?? null);
        $this->assertContains('stats-grid', $types);
        $this->assertContains('idcbis-links', $types);
        $this->assertContains('cta-banner', $types);

        $links = collect($content)->firstWhere('type', 'idcbis-links')['links'] ?? [];
        $this->assertCount(5, $links);
        $this->assertSame('/investigacion-terapias-avanzadas', $links[0]['url'] ?? null);
        $this->assertSame('Unidad de Terapias Avanzadas', $links[0]['label'] ?? null);
        $this->assertSame('/investigacion-celulas-progenitoras-hematopoyeticas', $links[1]['url'] ?? null);
        $this->assertSame('/investigacion-medicina-transfusional', $links[2]['url'] ?? null);
        $this->assertNotContains('idcbis-line-cards', $types);
    }

    /** @test */
    public function uta_section_links_to_four_lines()
    {
        $uta = require database_path('data/investigacion-terapias-avanzadas-content.php');
        $links = collect($uta)->firstWhere('type', 'idcbis-links')['links'] ?? [];

        $this->assertSame('hero', $uta[0]['type'] ?? null);
        $this->assertCount(4, $links);
        $this->assertSame('/investigacion-neurociencias', $links[0]['url'] ?? null);
        $this->assertSame('Neurociencias', $links[0]['label'] ?? null);
        $this->assertSame('/investigacion-ingenieria-tisular', $links[1]['url'] ?? null);
        $this->assertSame('Ingeniería tisular', $links[1]['label'] ?? null);
        $this->assertSame('/investigacion-innovacion-produccion', $links[2]['url'] ?? null);
        $this->assertSame('Innovación y producción', $links[2]['label'] ?? null);
        $this->assertSame('/investigacion-inmunoterapia', $links[3]['url'] ?? null);
        $this->assertSame('Inmunoterapia', $links[3]['label'] ?? null);
        $this->assertSame('media', collect($uta)->firstWhere('type', 'idcbis-links')['layout'] ?? null);
        $this->assertSame('/img/neurociencias/hero.jpg', $links[0]['image'] ?? null);
        $this->assertNotEmpty($links[1]['image'] ?? null);
        $this->assertNotEmpty($links[2]['image'] ?? null);
        $this->assertNotEmpty($links[3]['image'] ?? null);
        foreach ($links as $link) {
            $this->assertNotSame('', trim($link['imageAlt'] ?? ''));
        }
        $this->assertNotContains('idcbis-line-cards', array_column($uta, 'type'));
        $this->assertNotContains('cta-banner', array_column($uta, 'type'));
    }

    /** @test */
    public function cph_and_transfusional_content_have_expected_blocks()
    {
        $cph = require database_path('data/investigacion-celulas-progenitoras-hematopoyeticas-content.php');
        $imt = require database_path('data/investigacion-medicina-transfusional-content.php');
        $neu = require database_path('data/investigacion-neurociencias-content.php');

        $this->assertSame('carousel', $cph[0]['type'] ?? null);
        $this->assertContains('accordion', array_column($cph, 'type'));
        $this->assertContains('process-timeline', array_column($cph, 'type'));

        $this->assertSame('carousel', $imt[0]['type'] ?? null);
        $this->assertContains('dual-panel', array_column($imt, 'type'));
        $this->assertContains('process-timeline', array_column($imt, 'type'));

        $this->assertSame('carousel', $neu[0]['type'] ?? null);
        $this->assertSame('Neurociencias', $neu[0]['slides'][0]['title'] ?? null);
        $this->assertSame('idcbis-about', $neu[1]['type'] ?? null);
        $this->assertSame('Información general', $neu[1]['title'] ?? null);
        $this->assertNotContains('idcbis-anchor-nav', array_column($neu, 'type'));
        $this->assertSame([
            'Información general',
            'Integrantes',
            'Proyectos',
            'Publicaciones',
            'Tesis',
        ], [
            $neu[1]['title'] ?? null,
            $neu[2]['sectionTitle'] ?? null,
            $neu[3]['sectionTitle'] ?? null,
            $neu[4]['title'] ?? null,
            $neu[5]['title'] ?? null,
        ]);
        $this->assertNotContains('idcbis-links', array_column($neu, 'type'));
        $this->assertNotContains('idcbis-line-cards', array_column($neu, 'type'));
        $this->assertContains('idcbis-team-grid', array_column($neu, 'type'));
        $this->assertNotContains('accordion', array_column($neu, 'type'));
        $this->assertNotContains('idcbis-info-grid', array_column($neu, 'type'));

        $projectUrls = collect($neu)->firstWhere('id', 'neu_proyectos')['cards'] ?? [];
        $this->assertCount(7, $projectUrls);
        foreach ($projectUrls as $card) {
            $slug = ltrim($card['url'] ?? '', '/');
            $project = require database_path("data/{$slug}-content.php");
            $this->assertSame($card['title'], $project[0]['slides'][0]['title'] ?? null, $slug);
        }
    }

    /** @test */
    public function meta_descriptions_respect_seo_limit()
    {
        foreach ([
            'investigacion',
            'investigacion-terapias-avanzadas',
            'investigacion-celulas-progenitoras-hematopoyeticas',
            'investigacion-medicina-transfusional',
            'investigacion-neurociencias',
            'investigacion-neurociencias-trauma-raquimedular',
            'investigacion-neurociencias-cannabis-terapeutico',
            'investigacion-neurociencias-biomarcadores-alzheimer',
            'investigacion-neurociencias-progenitores-neurales',
            'investigacion-neurociencias-bioensambles-parkinson',
            'investigacion-neurociencias-isquemia-cerebral',
            'investigacion-neurociencias-injerto-nervioso-acelular',
            'investigacion-ingenieria-tisular',
            'investigacion-ingenieria-tisular-hueso',
            'investigacion-ingenieria-tisular-piel',
            'investigacion-ingenieria-tisular-cartilago',
            'investigacion-ingenieria-tisular-otras',
            'investigacion-ingenieria-tisular-3d-quyne',
            'investigacion-ingenieria-tisular-matriacel',
            'investigacion-ingenieria-tisular-pcem-tgpiel',
            'investigacion-ingenieria-tisular-fibroglic',
            'investigacion-ingenieria-tisular-hyalovite',
            'investigacion-ingenieria-tisular-dispositivos-osteocondrales',
            'investigacion-ingenieria-tisular-pcl-pva',
            'investigacion-ingenieria-tisular-vesiculas-extracelulares',
            'investigacion-ingenieria-tisular-progenitores-hematopoyeticos',
            'investigacion-ingenieria-tisular-tejido-vascular',
            'investigacion-innovacion-produccion',
            'investigacion-inmunoterapia',
            'investigacion-inmunoterapia-til-melanoma',
            'investigacion-inmunoterapia-tcr-vph',
            'investigacion-inmunoterapia-mama-triple-negativo',
        ] as $slug) {
            $meta = require database_path("data/{$slug}-meta.php");
            $this->assertLessThanOrEqual(160, mb_strlen($meta['meta_description'] ?? ''), $slug);
        }
    }

    /** @test */
    public function seeders_create_published_cms_pages()
    {
        \App\Models\User::factory()->create();

        $this->artisan('page:create-investigacion')->assertSuccessful();

        foreach ([
            'investigacion',
            'investigacion-celulas-progenitoras-hematopoyeticas',
            'investigacion-medicina-transfusional',
            'investigacion-terapias-avanzadas',
            'investigacion-neurociencias',
            'investigacion-neurociencias-trauma-raquimedular',
            'investigacion-neurociencias-cannabis-terapeutico',
            'investigacion-neurociencias-biomarcadores-alzheimer',
            'investigacion-neurociencias-progenitores-neurales',
            'investigacion-neurociencias-bioensambles-parkinson',
            'investigacion-neurociencias-isquemia-cerebral',
            'investigacion-neurociencias-injerto-nervioso-acelular',
            'investigacion-ingenieria-tisular',
            'investigacion-ingenieria-tisular-hueso',
            'investigacion-ingenieria-tisular-piel',
            'investigacion-ingenieria-tisular-cartilago',
            'investigacion-ingenieria-tisular-otras',
            'investigacion-ingenieria-tisular-3d-quyne',
            'investigacion-ingenieria-tisular-matriacel',
            'investigacion-ingenieria-tisular-pcem-tgpiel',
            'investigacion-ingenieria-tisular-fibroglic',
            'investigacion-ingenieria-tisular-hyalovite',
            'investigacion-ingenieria-tisular-dispositivos-osteocondrales',
            'investigacion-ingenieria-tisular-pcl-pva',
            'investigacion-ingenieria-tisular-vesiculas-extracelulares',
            'investigacion-ingenieria-tisular-progenitores-hematopoyeticos',
            'investigacion-ingenieria-tisular-tejido-vascular',
            'investigacion-innovacion-produccion',
            'investigacion-inmunoterapia',
            'investigacion-inmunoterapia-til-melanoma',
            'investigacion-inmunoterapia-tcr-vph',
            'investigacion-inmunoterapia-mama-triple-negativo',
        ] as $slug) {
            $this->assertDatabaseHas('pages', ['slug' => $slug, 'status' => 'published']);
        }
    }

    /** @test */
    public function inmunoterapia_projects_open_their_own_pages()
    {
        $hub = require database_path('data/investigacion-inmunoterapia-content.php');

        $this->assertNotContains('accordion', array_column($hub, 'type'));
        $this->assertNotContains('idcbis-anchor-nav', array_column($hub, 'type'));
        $this->assertSame('Tesis', $hub[5]['title'] ?? null);

        $cards = collect($hub)->firstWhere('id', 'inm_proyectos')['cards'] ?? [];
        $this->assertCount(3, $cards);

        foreach ($cards as $card) {
            $slug = ltrim($card['url'] ?? '', '/');
            $project = require database_path("data/{$slug}-content.php");
            $this->assertSame('carousel', $project[0]['type'] ?? null);
            $this->assertSame($card['title'], $project[0]['slides'][0]['title'] ?? null, $slug);
            $this->assertSame('idcbis-about', $project[1]['type'] ?? null);
            $this->assertSame('cta-banner', $project[array_key_last($project)]['type'] ?? null);
            $this->assertNotSame('', trim($project[1]['content'] ?? ''));
        }

        $til = require database_path('data/investigacion-inmunoterapia-til-melanoma-content.php');
        $this->assertStringContainsString('linfocitos infiltrantes de tumor', $til[1]['content']);

        $tcr = require database_path('data/investigacion-inmunoterapia-tcr-vph-content.php');
        $this->assertStringContainsString('oncoproteínas E6 y E7', $tcr[1]['content']);

        $cmtn = require database_path('data/investigacion-inmunoterapia-mama-triple-negativo-content.php');
        $this->assertStringContainsString('cáncer de mama triple negativo', $cmtn[1]['content']);
        $this->assertSame('icmt_figuras', collect($cmtn)->firstWhere('type', 'idcbis-services')['id'] ?? null);
    }

    /** @test */
    public function ingenieria_tisular_opens_lines_and_project_pages()
    {
        $hub = require database_path('data/investigacion-ingenieria-tisular-content.php');

        $this->assertSame('carousel', $hub[0]['type'] ?? null);
        $this->assertSame('Ingeniería de tejidos', $hub[0]['slides'][0]['title'] ?? null);

        $this->assertNotContains('idcbis-anchor-nav', array_column($hub, 'type'));
        $this->assertSame([
            'Información general',
            'Integrantes',
            'Proyectos',
            'Publicaciones',
            'Tesis',
        ], [
            $hub[1]['title'] ?? null,
            $hub[2]['sectionTitle'] ?? null,
            $hub[3]['sectionTitle'] ?? null,
            $hub[4]['title'] ?? null,
            $hub[5]['title'] ?? null,
        ]);

        $rail = collect($hub)->firstWhere('id', 'it_lineas');
        $this->assertSame('idcbis-expanding-cards', $rail['type'] ?? null);
        $this->assertCount(4, $rail['cards'] ?? []);
        $this->assertSame(4, $rail['visibleCount'] ?? null);

        $team = collect($hub)->firstWhere('id', 'it_equipo');
        $this->assertCount(7, $team['members'] ?? []);
        $this->assertSame('Ingrid Silva', $team['members'][0]['name'] ?? null);

        $awards = collect($hub)->firstWhere('id', 'it_reconocimientos');
        $this->assertCount(6, $awards['items'] ?? []);

        $lines = [
            'investigacion-ingenieria-tisular-hueso' => 'Hueso',
            'investigacion-ingenieria-tisular-piel' => 'Piel',
            'investigacion-ingenieria-tisular-cartilago' => 'Cartílago',
            'investigacion-ingenieria-tisular-otras' => 'Otras líneas de investigación',
        ];

        foreach ($lines as $slug => $title) {
            $line = require database_path("data/{$slug}-content.php");
            $this->assertSame($title, $line[0]['slides'][0]['title'] ?? null, $slug);
            $cards = collect($line)->firstWhere('type', 'idcbis-services')['cards'] ?? [];
            $this->assertNotEmpty($cards, $slug);

            foreach ($cards as $card) {
                $projectSlug = ltrim($card['url'] ?? '', '/');
                $project = require database_path("data/{$projectSlug}-content.php");
                $this->assertSame('carousel', $project[0]['type'] ?? null, $projectSlug);
                $this->assertSame($card['title'], $project[0]['slides'][0]['title'] ?? null, $projectSlug);
                $this->assertSame('cta-banner', $project[array_key_last($project)]['type'] ?? null, $projectSlug);
                $this->assertNotSame('', trim(collect($project)->firstWhere('type', 'idcbis-about')['content'] ?? ''));
            }
        }

        $quyne = require database_path('data/investigacion-ingenieria-tisular-3d-quyne-content.php');
        $this->assertSame('idcbis-anchor-nav', $quyne[1]['type'] ?? null);
        $this->assertCount(5, $quyne[1]['links'] ?? []);
        $this->assertStringContainsString('canal medular', collect($quyne)->firstWhere('anchorId', 'presentacion')['content'] ?? '');
    }
}
