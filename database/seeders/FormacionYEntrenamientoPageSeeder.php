<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsCmsPageFromDataFiles;
use Illuminate\Database\Seeder;

class FormacionYEntrenamientoPageSeeder extends Seeder
{
    use SeedsCmsPageFromDataFiles;

    public function run(): void
    {
        $page = $this->seedPageFromDataFiles('formacion-y-entrenamiento', [
            'title' => 'Formación y entrenamiento | IDCBIS',
            'meta_title' => 'Formación y entrenamiento | IDCBIS',
            'meta_description' => 'Formación y entrenamiento científico del IDCBIS: 9 escenarios, prácticas, pasantías y estancias de investigación.',
            'meta_keywords' => 'IDCBIS, formación, entrenamiento, pasantías, prácticas, estancias, InnovaTour',
        ]);

        if ($page && $this->command) {
            $this->command->info('Página creada/actualizada: /formacion-y-entrenamiento');
        }
    }
}
