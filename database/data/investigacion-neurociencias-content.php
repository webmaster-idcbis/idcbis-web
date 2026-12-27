<?php

require_once __DIR__.'/investigacion-linea-bloques.php';

/**
 * /investigacion-neurociencias
 * Misma estructura de las líneas de investigación.
 * Cada proyecto abre su propia página.
 */

$imagen = '/img/neurociencias/hero.jpg';

return investigacionLineaPagina([
    'prefix' => 'neu',
    'title' => 'Neurociencias',
    'heroDescription' => 'Unidad de Terapias Avanzadas. El grupo estudia el sistema nervioso y la neuroregeneración.',
    'image' => $imagen,
    'infoImage' => '/img/neurociencias/grupo.jpg',
    'infoImageAlt' => 'Neuronas de médula espinal teñidas. Imagen de dominio público, Berkshire Community College Bioscience Image Library.',
    'infoContent' => "El grupo de Neurociencias de la Unidad de Terapias Avanzadas del IDCBIS es un equipo multidisciplinario enfocado en descifrar los mecanismos del sistema nervioso y transformar ese conocimiento en soluciones terapéuticas de vanguardia.\n\nCombinando rigurosidad científica y tecnología de punta, abordamos el estudio de las enfermedades neurológicas y la neuroregeneración a través de un enfoque traslacional integral que abarca tres niveles estratégicos: estudios in vitro, modelos in vivo (preclínicos) e investigación clínica.\n\nEl Dr. Carlos Ayala Grosso es el líder científico de investigación en Neurociencias. Tiene una maestría en Bioquímica del IVIC, Venezuela, y un doctorado en Farmacología de la Universidad McGill, en Montreal, Canadá. Coordina un grupo enfocado en biomarcadores asociados al deterioro cognitivo y olfatorio, y en técnicas para el estudio de precursores olfatorios y células estromales mesenquimales.",
    'membersId' => 'neu_integrantes',
    'membersSubtitle' => 'Equipo del grupo de Neurociencias en la Unidad de Terapias Avanzadas.',
    'members' => [
        [
            'id' => 'neu_m1',
            'name' => 'Carlos Ayala Grosso',
            'role' => 'Líder científico de investigación en Neurociencias',
            'credentials' => 'Biólogo, MSc., Ph.D.',
            'email' => 'c1ayala@idcbis.org.co',
            'image' => '/img/Lideres/LIDERES-1000x1000-Dr-Carlos-Ayala.jpg',
            'photoSlug' => 'carlos-ayala-grosso',
        ],
        [
            'id' => 'neu_m2',
            'name' => 'Deisy Carolina Rodriguez Lancheros',
            'role' => 'Investigador',
            'credentials' => 'Químico, MSc., cPh.D.',
            'email' => '',
            'image' => '',
            'photoSlug' => '',
        ],
        [
            'id' => 'neu_m3',
            'name' => 'Yoly Carolina Rodriguez-Rojas',
            'role' => 'Investigador',
            'credentials' => 'Ing. biomédica, eMSc.',
            'email' => '',
            'image' => '',
            'photoSlug' => '',
        ],
        [
            'id' => 'neu_m4',
            'name' => 'Daniela Johanna Rodriguez Rico',
            'role' => 'Investigador',
            'credentials' => 'Biólogo, eMSc.',
            'email' => '',
            'image' => '',
            'photoSlug' => '',
        ],
    ],
    'projectsId' => 'neu_proyectos',
    'projectsSubtitle' => 'Elija un proyecto para abrir su ficha. En pantalla grande se ven cuatro tarjetas.',
    'projects' => [
        [
            'id' => 'neu_p1',
            'kicker' => 'Proyecto',
            'title' => 'Trauma raquimedular',
            'description' => 'Línea del grupo de Neurociencias.',
            'linkText' => 'Abrir proyecto',
            'url' => '/investigacion-neurociencias-trauma-raquimedular',
            'image' => '/img/neurociencias/trauma-raquimedular.jpg',
            'accent' => '#003C5F',
        ],
        [
            'id' => 'neu_p2',
            'kicker' => 'Proyecto',
            'title' => 'Cannabis terapéutico',
            'description' => 'Línea del grupo de Neurociencias.',
            'linkText' => 'Abrir proyecto',
            'url' => '/investigacion-neurociencias-cannabis-terapeutico',
            'image' => '/img/neurociencias/cannabis-terapeutico.jpg',
            'accent' => '#005674',
        ],
        [
            'id' => 'neu_p3',
            'kicker' => 'Proyecto',
            'title' => 'Biomarcadores en Alzheimer',
            'description' => 'Línea del grupo de Neurociencias.',
            'linkText' => 'Abrir proyecto',
            'url' => '/investigacion-neurociencias-biomarcadores-alzheimer',
            'image' => '/img/neurociencias/biomarcadores-alzheimer.jpg',
            'accent' => '#0B4F6C',
        ],
        [
            'id' => 'neu_p4',
            'kicker' => 'Proyecto',
            'title' => 'Progenitores neurales',
            'description' => 'Línea del grupo de Neurociencias.',
            'linkText' => 'Abrir proyecto',
            'url' => '/investigacion-neurociencias-progenitores-neurales',
            'image' => '/img/neurociencias/progenitores-neurales.jpg',
            'accent' => '#008996',
        ],
        [
            'id' => 'neu_p5',
            'kicker' => 'Proyecto',
            'title' => 'Bioensambles en Parkinson',
            'description' => 'Línea del grupo de Neurociencias.',
            'linkText' => 'Abrir proyecto',
            'url' => '/investigacion-neurociencias-bioensambles-parkinson',
            'image' => '/img/neurociencias/bioensambles-parkinson.jpg',
            'accent' => '#003C5F',
        ],
        [
            'id' => 'neu_p6',
            'kicker' => 'Proyecto',
            'title' => 'Isquemia cerebral',
            'description' => 'Línea del grupo de Neurociencias.',
            'linkText' => 'Abrir proyecto',
            'url' => '/investigacion-neurociencias-isquemia-cerebral',
            'image' => '/img/neurociencias/isquemia-cerebral.jpg',
            'accent' => '#005674',
        ],
        [
            'id' => 'neu_p7',
            'kicker' => 'Proyecto',
            'title' => 'Injerto nervioso acelular',
            'description' => 'Línea del grupo de Neurociencias.',
            'linkText' => 'Abrir proyecto',
            'url' => '/investigacion-neurociencias-injerto-nervioso-acelular',
            'image' => '/img/neurociencias/injerto-nervioso-acelular.jpg',
            'accent' => '#0B4F6C',
        ],
    ],
    'ctaButtons' => [
        [
            'id' => 'neu_cta_lineas',
            'url' => '/lineas-de-investigacion',
            'icon' => '←',
            'label' => 'Volver a las líneas',
            'variant' => 'primary',
        ],
        [
            'id' => 'neu_cta_back',
            'url' => '/investigacion-terapias-avanzadas',
            'icon' => '←',
            'label' => 'Volver a la unidad',
            'variant' => 'outline',
        ],
    ],
]);
