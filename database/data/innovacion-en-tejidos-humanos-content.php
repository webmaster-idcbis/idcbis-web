<?php

require_once __DIR__.'/investigacion-linea-bloques.php';

/**
 * /innovacion-en-tejidos-humanos
 * Misma estructura de las líneas de investigación.
 */

$imagen = '/img/Servicios%20Home/BT-1200x800.png';

return investigacionLineaPagina([
    'prefix' => 'ithu',
    'title' => 'Innovación en tejidos humanos',
    'heroDescription' => 'Línea de investigación del IDCBIS. Selección, preservación y disposición de tejidos humanos para trasplantes e implantes.',
    'image' => $imagen,
    'infoImage' => $imagen,
    'infoImageAlt' => 'Fragmento de tejido humano sostenido con pinzas.',
    'infoContent' => "Esta línea trabaja en los procesos para seleccionar, preservar y disponer tejidos humanos destinados a trasplantes e implantes.\n\nEl propósito es asegurar tejidos aptos para uso terapéutico, con criterios de calidad y trazabilidad. El detalle de integrantes, proyectos, publicaciones y tesis se organiza en las secciones siguientes.",
]);
