<?php

require_once __DIR__.'/investigacion-linea-bloques.php';

/**
 * /investigacion-clinica-asuntos-regulatorios
 * Misma estructura de las líneas de investigación.
 */

$imagen = '/img/Servicios%20Home/TE-AV-1200x800.png';

return investigacionLineaPagina([
    'prefix' => 'icr',
    'title' => 'Investigación clínica y asuntos regulatorios',
    'heroDescription' => 'Línea de investigación del IDCBIS. Estudios clínicos y requisitos regulatorios para avanzar hacia el uso en pacientes.',
    'image' => $imagen,
    'infoImage' => $imagen,
    'infoImageAlt' => 'Objetivos de un microscopio de laboratorio.',
    'infoContent' => "Esta línea articula los estudios clínicos y los requisitos regulatorios para que los desarrollos del instituto puedan avanzar hacia su uso en pacientes.\n\nAcompaña el paso del laboratorio a la evidencia clínica y a las condiciones que exige el uso en salud. El detalle de integrantes, proyectos, publicaciones y tesis se organiza en las secciones siguientes.",
]);
