<?php

require_once __DIR__.'/investigacion-linea-bloques.php';

/**
 * /innovacion-biofarmaceutica
 * Misma estructura de las líneas de investigación.
 */

$imagen = '/img/Servicios%20Home/TE-AV-1200x800.png';

return investigacionLineaPagina([
    'prefix' => 'ibf',
    'title' => 'Innovación biofarmacéutica',
    'heroDescription' => 'Línea de investigación del IDCBIS. Productos biofarmacéuticos y biodispositivos con aplicación en salud.',
    'image' => $imagen,
    'infoImage' => $imagen,
    'infoImageAlt' => 'Objetivos de un microscopio de laboratorio.',
    'infoContent' => "Esta línea desarrolla productos biofarmacéuticos y biodispositivos con aplicación en salud.\n\nEl trabajo articula el diseño, la evaluación y el avance de estos desarrollos para su uso potencial en el sistema de salud. El detalle de integrantes, proyectos, publicaciones y tesis se organiza en las secciones siguientes.",
]);
