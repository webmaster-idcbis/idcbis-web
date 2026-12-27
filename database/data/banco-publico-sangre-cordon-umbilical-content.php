<?php

require_once __DIR__.'/investigacion-linea-bloques.php';

/**
 * /banco-publico-sangre-cordon-umbilical
 * Línea de investigación con la misma estructura de las demás líneas.
 * El banco ya no capta unidades: Programa Cordial se cuenta como hecho, sin llamado a donar.
 */

$imagen = '/img/Servicios%20Home/B-Cordon-1200x800.png';
$youtube = 'https://www.youtube.com/watch?v=j77XcTWZxrM';
$stemCellsFacts = 'https://www.aboutstemcells.org/donation-banking';

return investigacionLineaPagina([
    'prefix' => 'bscu',
    'title' => 'Banco de sangre de cordón umbilical',
    'heroDescription' => 'Línea de investigación del IDCBIS. Banqueo y trasplante de células progenitoras hematopoyéticas de cordón umbilical.',
    'image' => $imagen,
    'infoImage' => $imagen,
    'infoImageAlt' => 'Profesional del banco de cordón umbilical retira unidades criopreservadas de un tanque de nitrógeno líquido.',
    'infoContent' => "La línea de investigación del Banco de Sangre de Cordón Umbilical estudia el banqueo y el trasplante de células progenitoras hematopoyéticas obtenidas de cordón umbilical. Es el único registro público de este tipo en Colombia y cuenta con su propio algoritmo de búsqueda de compatibilidad.\n\nAl 13 de junio de 2026 se han distribuido 98 unidades para trasplante. Desde 2017 se han realizado más de 95 infusiones para enfermedades graves de la sangre. El registro y el dispositivo de búsqueda alcanzaron madurez tecnológica TRL-9, con más de cinco algoritmos y más de 465 búsquedas de compatibilidad HLA.\n\nEl Programa Cordial acompañó la donación altruista entre 2013 y 2022. En ese periodo se abordaron más de 23.000 gestantes. Las unidades se procesaron y criopreservaron con los estándares FACT-Netcord, cuarta versión. El banco ya no capta unidades nuevas.\n\nEl video del proyecto está en {$youtube}. Una explicación general de donación y banqueo, sin llamado a donar en el IDCBIS, está en {$stemCellsFacts}. Los centros de trasplante escriben a bandecordonumbilical@idcbis.org.co.",
    'membersId' => 'bscu_team',
    'membersSubtitle' => 'Equipo de investigación del banco. La mayoría de quienes han pasado por el grupo son mujeres.',
    'members' => [
        [
            'id' => 'bscu_tm1',
            'name' => 'Ana María Perdomo Arciniegas',
            'role' => 'Investigadora principal',
            'email' => 'amperdomo@idcbis.org.co',
            'image' => '/img/Lideres/LIDERES-1000x1000-Ana-Maria-Perdomo.jpg',
            'photoSlug' => 'ana-maria-perdomo',
            'credentials' => 'Médica cirujana. MSc. Fisiología. Ph.D. Ciencias biomédicas.',
        ],
        [
            'id' => 'bscu_tm2',
            'name' => 'Bellaneth Devia Mejía',
            'role' => 'Coinvestigadora',
            'email' => 'bdevia@idcbis.org.co',
            'image' => '',
            'photoSlug' => '',
            'credentials' => 'Bióloga. MSc. Microbiología. Estudiante de doctorado en Biotecnología.',
        ],
        [
            'id' => 'bscu_tm3',
            'name' => 'Andrea Marisol Moreno González',
            'role' => 'Coinvestigadora',
            'email' => '',
            'image' => '',
            'photoSlug' => '',
            'credentials' => 'Bacterióloga. MSc. Inmunología.',
        ],
        [
            'id' => 'bscu_tm4',
            'name' => 'Karen Yurany Urrego Orrego',
            'role' => 'Coinvestigadora',
            'email' => 'kyurrego@idcbis.org.co',
            'image' => '',
            'photoSlug' => '',
            'credentials' => 'Bacterióloga. Estudiante de maestría en Bioquímica.',
        ],
        [
            'id' => 'bscu_tm5',
            'name' => 'Paula Alejandra Rozo Penagos',
            'role' => 'Coinvestigadora',
            'email' => '',
            'image' => '',
            'photoSlug' => '',
            'credentials' => 'Bióloga. Gestión documental.',
        ],
        [
            'id' => 'bscu_tm6',
            'name' => 'Jennifer Torres Amado',
            'role' => 'Aseguramiento de la calidad',
            'email' => 'jtorres@idcbis.org.co',
            'image' => '',
            'photoSlug' => '',
            'credentials' => 'Bacterióloga. Esp. Dirección y gestión de la calidad. MSc. Calidad y gestión integral.',
        ],
        [
            'id' => 'bscu_tm7',
            'name' => 'Laura Isabel Paipa Zambrano',
            'role' => 'Procesos de calidad',
            'email' => '',
            'image' => '',
            'photoSlug' => '',
            'credentials' => 'Ingeniera industrial.',
        ],
        [
            'id' => 'bscu_tm8',
            'name' => 'Sara Esther Builes Montes',
            'role' => 'Coordinación médica del Programa Cordial',
            'email' => '',
            'image' => '',
            'photoSlug' => '',
            'credentials' => 'Médica. Esp. Promoción y comunicación para la salud.',
        ],
        [
            'id' => 'bscu_tm9',
            'name' => 'Lady Johanna Triviño Barón',
            'role' => 'Coordinación de enfermería del Programa Cordial',
            'email' => 'ltrivino@idcbis.org.co',
            'image' => '',
            'photoSlug' => '',
            'credentials' => 'Enfermera. Esp. Salud familiar y comunitaria.',
        ],
        [
            'id' => 'bscu_tm10',
            'name' => 'Catalina Machuca Acevedo',
            'role' => 'Coinvestigadora',
            'email' => '',
            'image' => '',
            'photoSlug' => '',
            'credentials' => 'Microbióloga. MSc. Ciencias biológicas.',
        ],
        [
            'id' => 'bscu_tm11',
            'name' => 'Juan Camilo Lozano',
            'role' => 'Desarrollo de IDCBISMatch',
            'email' => '',
            'image' => '',
            'photoSlug' => '',
            'credentials' => 'Ingeniero electrónico. MSc. Ingeniería biomédica. MSc. Ciencias de la computación.',
        ],
    ],
    'projectsId' => 'bscu_proyectos',
    'projectsSubtitle' => 'Proyectos y desarrollos de la línea de sangre de cordón umbilical.',
    'projects' => [
        [
            'id' => 'bscu_inv1',
            'kicker' => 'Proyecto',
            'title' => 'Registro y dispositivo TRL-9',
            'description' => 'Primer sistema de búsquedas de compatibilidad del país, con más de cinco algoritmos y más de 465 búsquedas HLA.',
            'linkText' => 'Ver información general',
            'url' => '#informacion',
            'image' => $imagen,
            'accent' => '#003C5F',
        ],
        [
            'id' => 'bscu_inv2',
            'kicker' => 'Proyecto',
            'title' => 'Primer trasplante, 2017',
            'description' => 'La primera unidad de una donante colombiana se trasplantó en Medellín, en un paciente pediátrico de ocho meses.',
            'linkText' => 'Ver información general',
            'url' => '#informacion',
            'image' => $imagen,
            'accent' => '#005674',
        ],
        [
            'id' => 'bscu_inv3',
            'kicker' => 'Proyecto',
            'title' => 'Descongelación, potencia y HLA-B',
            'description' => 'La línea estudia descongelación y expansión en fisioxia, pruebas de potencia y el péptido líder del HLA-B.',
            'linkText' => 'Ver información general',
            'url' => '#informacion',
            'image' => $imagen,
            'accent' => '#0B4F6C',
        ],
        [
            'id' => 'bscu_inv4',
            'kicker' => 'Proyecto',
            'title' => 'Seguimiento con HOMI',
            'description' => 'Con la Fundación HOMI se revisan 56 pacientes pediátricos que recibieron unidades del banco.',
            'linkText' => 'Ver información general',
            'url' => '#informacion',
            'image' => $imagen,
            'accent' => '#008996',
        ],
    ],
    'publicationsSubtitle' => 'Evidencia publicada y reconocimientos de la línea.',
    'publications' => [
        [
            'id' => 'bscu_pub1',
            'title' => 'Artículos indexados',
            'description' => 'Más de 12 artículos en revistas indexadas sobre el banco, el trasplante y los métodos del grupo.',
        ],
        [
            'id' => 'bscu_pub2',
            'title' => 'Patente concedida',
            'description' => 'La línea cuenta con una patente concedida asociada a sus desarrollos.',
        ],
        [
            'id' => 'bscu_pub3',
            'title' => 'Reporte WMDA 2022',
            'description' => 'Colombia distribuyó el 85 % de las unidades de sangre de cordón de Suramérica entre 2020 y 2022.',
        ],
    ],
]);
