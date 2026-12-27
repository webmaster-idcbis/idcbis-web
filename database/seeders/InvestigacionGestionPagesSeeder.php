<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsCmsPageFromDataFiles;
use Illuminate\Database\Seeder;

class InvestigacionGestionPagesSeeder extends Seeder
{
    use SeedsCmsPageFromDataFiles;

    public function run(): void
    {
        $pages = [
            'idcbis-como-actor-ctei' => [
                'title' => 'IDCBIS como actor del Ecosistema CTeI | IDCBIS',
                'meta_title' => 'IDCBIS como actor del Ecosistema CTeI | IDCBIS',
                'meta_description' => 'El IDCBIS como actor del ecosistema CTeI: cuádruple hélice, reconocimiento MinCiencias y cadena de traslación biomédica.',
                'meta_keywords' => 'IDCBIS, CTeI, ecosistema, MinCiencias, traslación biomédica',
            ],
            'gimttyc' => [
                'title' => 'Grupo de Investigación en Medicina Transfusional, Tisular y Celular (GIMTTyC) | IDCBIS',
                'meta_title' => 'GIMTTyC | IDCBIS',
                'meta_description' => 'Grupo GIMTTyC del IDCBIS: categoría A1 MinCiencias, Comité de Investigación y ruta de evaluación de proyectos.',
                'meta_keywords' => 'IDCBIS, GIMTTyC, Comité de Investigación, MinCiencias, proyectos',
            ],
            'consultorias' => [
                'title' => 'Consultorías | IDCBIS',
                'meta_title' => 'Consultorías | IDCBIS',
                'meta_description' => 'Consultorías a la medida del IDCBIS para personas naturales e instituciones interesadas en asesoría técnica especializada.',
                'meta_keywords' => 'IDCBIS, consultorías, asesoría, Gestión de la Investigación',
            ],
            'alianzas-y-transferencia-tecnologica' => [
                'title' => 'Alianzas y transferencia tecnológica | IDCBIS',
                'meta_title' => 'Alianzas y transferencia tecnológica | IDCBIS',
                'meta_description' => 'Alianzas y cooperación estratégica del IDCBIS: red en 9 países, transferencia tecnológica y 11 tecnologías disponibles.',
                'meta_keywords' => 'IDCBIS, alianzas, transferencia tecnológica, cooperación, convenios',
            ],
        ];

        foreach ($pages as $slug => $defaults) {
            $page = $this->seedPageFromDataFiles($slug, $defaults);

            if ($page && $this->command) {
                $this->command->info("Página creada/actualizada: /{$slug}");
            }
        }
    }
}
