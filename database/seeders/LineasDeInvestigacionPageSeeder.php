<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsCmsPageFromDataFiles;
use Illuminate\Database\Seeder;

class LineasDeInvestigacionPageSeeder extends Seeder
{
    use SeedsCmsPageFromDataFiles;

    public function run(): void
    {
        $pages = [
            'lineas-de-investigacion' => [
                'title' => 'Líneas de investigación | IDCBIS',
                'meta_title' => 'Líneas de investigación | IDCBIS',
                'meta_description' => 'Líneas de investigación del IDCBIS: UIT, biofarmacéutica, inmunoterapias, cordón umbilical, neurociencias, tejidos y regulación.',
                'meta_keywords' => 'IDCBIS, líneas de investigación, UIT, inmunoterapia, neurociencias, cordón umbilical',
            ],
            'innovacion-biofarmaceutica' => [
                'title' => 'Innovación biofarmacéutica | IDCBIS',
                'meta_title' => 'Innovación biofarmacéutica | IDCBIS',
                'meta_description' => 'Línea de innovación biofarmacéutica del IDCBIS: productos biofarmacéuticos y biodispositivos para la salud.',
                'meta_keywords' => 'IDCBIS, innovación biofarmacéutica, biodispositivos',
            ],
            'innovacion-en-tejidos-humanos' => [
                'title' => 'Innovación en tejidos humanos | IDCBIS',
                'meta_title' => 'Innovación en tejidos humanos | IDCBIS',
                'meta_description' => 'Línea de innovación en tejidos humanos del IDCBIS: selección, preservación y disposición para trasplantes e implantes.',
                'meta_keywords' => 'IDCBIS, tejidos humanos, trasplante, implante',
            ],
            'investigacion-clinica-asuntos-regulatorios' => [
                'title' => 'Investigación clínica y asuntos regulatorios | IDCBIS',
                'meta_title' => 'Investigación clínica y asuntos regulatorios | IDCBIS',
                'meta_description' => 'Línea de investigación clínica y asuntos regulatorios del IDCBIS para el avance de sus desarrollos hacia el uso en pacientes.',
                'meta_keywords' => 'IDCBIS, investigación clínica, asuntos regulatorios',
            ],
            'investigacion-ingenieria-tisular' => [
                'title' => 'Ingeniería tisular | IDCBIS',
            ],
            'investigacion-inmunoterapia' => [
                'title' => 'Inmunoterapias | IDCBIS',
            ],
            'investigacion-neurociencias' => [
                'title' => 'Neurociencias | IDCBIS',
            ],
            'banco-publico-sangre-cordon-umbilical' => [
                'title' => 'Banco de Sangre de Cordón Umbilical | IDCBIS',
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
