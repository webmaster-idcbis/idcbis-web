<?php

/**
 * Plantilla común de una línea de investigación.
 * Orden: información general, integrantes, proyectos, publicaciones y tesis.
 * El diseño sigue la portada de Ingeniería de tejidos.
 */

function investigacionLineaHero(
    string $id,
    string $title,
    string $description,
    string $image
): array {
    $overlay = 'linear-gradient(90deg, rgba(0, 60, 95, 0.92) 0%, rgba(0, 86, 116, 0.72) 46%, rgba(0, 60, 95, 0.28) 100%)';

    return [
        'id' => $id,
        'type' => 'carousel',
        'height' => '620px',
        'slides' => [
            [
                'id' => $id.'_s1',
                'link' => null,
                'image' => $image,
                'title' => $title,
                'overlay' => $overlay,
                'buttonUrl' => '#informacion',
                'buttonText' => 'Ver la información',
                'description' => $description,
            ],
        ],
        'content' => null,
        'overlay' => $overlay,
        'variant' => 'hero-full',
        'autoPlay' => false,
        'buttonBg' => '#C4A140',
        'buttonColor' => '#003C5F',
        'fullBleed' => true,
        'textAlign' => 'left',
        'showArrows' => false,
        'borderRadius' => '0px',
        'verticalAlign' => 'center',
        'showIndicators' => false,
    ];
}

function investigacionLineaPendiente(string $id, string $title, string $description): array
{
    return [
        [
            'id' => $id,
            'title' => $title,
            'description' => $description,
        ],
    ];
}

function investigacionLineaProyectoPendiente(string $prefix, string $image): array
{
    return [
        [
            'id' => $prefix.'_p_pendiente',
            'kicker' => 'Proyecto',
            'title' => 'Proyectos en preparación',
            'description' => 'Los proyectos de esta línea se publicarán en esta sección.',
            'linkText' => 'Ver información general',
            'url' => '#informacion',
            'image' => $image,
            'accent' => '#005674',
        ],
    ];
}

function investigacionLineaPagina(array $line): array
{
    $prefix = $line['prefix'];
    $title = $line['title'];
    $image = $line['image'];
    $projects = $line['projects'] ?? [];
    if ($projects === []) {
        $projects = investigacionLineaProyectoPendiente($prefix, $image);
    }

    $publications = $line['publications'] ?? [];
    if ($publications === []) {
        $publications = investigacionLineaPendiente(
            $prefix.'_pub_pendiente',
            'Publicaciones en preparación',
            'Las publicaciones de esta línea se publicarán en esta sección.'
        );
    }

    $theses = $line['theses'] ?? [];
    if ($theses === []) {
        $theses = investigacionLineaPendiente(
            $prefix.'_tesis_pendiente',
            'Tesis en preparación',
            'Las tesis de esta línea se publicarán en esta sección.'
        );
    }

    $members = $line['members'] ?? [];
    $membersSubtitle = $line['membersSubtitle']
        ?? ($members === []
            ? 'El listado de integrantes de esta línea se publicará en esta sección.'
            : 'Equipo de la línea de investigación.');

    $ctaButtons = $line['ctaButtons'] ?? [
        [
            'id' => $prefix.'_cta_back',
            'url' => '/lineas-de-investigacion',
            'icon' => '←',
            'label' => 'Volver a las líneas',
            'variant' => 'primary',
        ],
    ];

    return [
        investigacionLineaHero(
            $prefix.'_hero',
            $title,
            $line['heroDescription'],
            $image
        ),
        [
            'id' => $prefix.'_informacion',
            'type' => 'idcbis-about',
            'variant' => 'clean',
            'anchorId' => 'informacion',
            'scrollMargin' => '96px',
            'fullBleed' => true,
            'blockLabel' => 'Información general',
            'title' => 'Información general',
            'contentSize' => '1.125rem',
            'image' => $line['infoImage'] ?? $image,
            'imageAlt' => $line['infoImageAlt'] ?? ('Imagen de la línea '.$title.'.'),
            'plainImage' => $line['plainImage'] ?? false,
            'buttonText' => 'Ver integrantes',
            'buttonUrl' => '#integrantes',
            'content' => $line['infoContent'],
        ],
        [
            'id' => $line['membersId'] ?? $prefix.'_integrantes',
            'type' => 'idcbis-team-grid',
            'anchorId' => 'integrantes',
            'fullBleed' => true,
            'blockLabel' => 'Integrantes',
            'sectionTitle' => 'Integrantes',
            'sectionSubtitle' => $membersSubtitle,
            'members' => $members,
        ],
        [
            'id' => $line['projectsId'] ?? $prefix.'_proyectos',
            'type' => 'idcbis-expanding-cards',
            'anchorId' => 'proyectos',
            'fullBleed' => true,
            'blockLabel' => 'Proyectos',
            'sectionTitle' => 'Proyectos',
            'sectionSubtitle' => $line['projectsSubtitle']
                ?? 'En pantalla grande se ven hasta cuatro tarjetas. La activa se amplía y muestra su descripción.',
            'visibleCount' => min(4, max(1, count($projects))),
            'cards' => $projects,
        ],
        [
            'id' => $line['publicationsId'] ?? $prefix.'_publicaciones',
            'type' => 'idcbis-card-grid',
            'anchorId' => 'publicaciones',
            'fullBleed' => true,
            'columns' => 3,
            'backgroundColor' => '#f5f8fa',
            'blockLabel' => 'Publicaciones',
            'title' => 'Publicaciones',
            'subtitle' => $line['publicationsSubtitle'] ?? 'Publicaciones y reconocimientos de la línea.',
            'items' => $publications,
        ],
        [
            'id' => $prefix.'_tesis',
            'type' => 'idcbis-card-grid',
            'anchorId' => 'tesis',
            'fullBleed' => true,
            'columns' => 3,
            'backgroundColor' => '#ffffff',
            'blockLabel' => 'Tesis',
            'title' => 'Tesis',
            'subtitle' => $line['thesesSubtitle'] ?? 'Tesis asociadas a la línea.',
            'items' => $theses,
        ],
        [
            'id' => $prefix.'_cta',
            'type' => 'cta-banner',
            'title' => 'Líneas de investigación',
            'buttons' => $ctaButtons,
            'subtitle' => 'Regrese al listado de líneas del IDCBIS.',
            'fullBleed' => true,
            'blockLabel' => 'Llamado a la acción',
            'backgroundColor' => 'linear-gradient(135deg, #005674 0%, #008996 100%)',
        ],
    ];
}
