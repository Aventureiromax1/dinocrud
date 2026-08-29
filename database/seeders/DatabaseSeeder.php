<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dinossauro;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Dinossauro::create([
            'nome' => 'Tyrannosaurus rex',
            'periodo' => 'Cretáceo',
            'dieta' => 'Carnívoro',
            'comprimento' => '12 metros',
            'peso' => '8 toneladas',
            'descricao' => 'Um dos maiores predadores terrestres que já existiram, famoso pela mordida mais potente entre todos os animais terrestres conhecidos.',
            'imagem_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c9/Tyrannosaurus_rex_Field_Museum.jpg/1200px-Tyrannosaurus_rex_Field_Museum.jpg',
            'tipo_cadastro' => 'automatico'
        ]);

        Dinossauro::create([
            'nome' => 'Triceratops',
            'periodo' => 'Cretáceo',
            'dieta' => 'Herbívoro',
            'comprimento' => '9 metros',
            'peso' => '6 toneladas',
            'descricao' => 'Dinossauro herbívoro quadrúpede com três chifres distintos e um grande escudo ósseo na nuca para defesa contra predadores.',
            'imagem_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c5/Triceratops_marsh_1896.jpg/1200px-Triceratops_marsh_1896.jpg',
            'tipo_cadastro' => 'automatico'
        ]);

        Dinossauro::create([
            'nome' => 'Velociraptor',
            'periodo' => 'Cretáceo',
            'dieta' => 'Carnívoro',
            'comprimento' => '2 metros',
            'peso' => '15 kg',
            'descricao' => 'Pequeno e ágil terópode bípede com uma garra retrátil em formato de foice no segundo dedo de cada pata traseira.',
            'imagem_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a6/Velociraptor_fruita_2.jpg/1280px-Velociraptor_fruita_2.jpg',
            'tipo_cadastro' => 'automatico'
        ]);

        Dinossauro::create([
            'nome' => 'Brachiosaurus',
            'periodo' => 'Jurássico',
            'dieta' => 'Herbívoro',
            'comprimento' => '26 metros',
            'peso' => '40 toneladas',
            'descricao' => 'Gigantesco saurópode com pescoço longo desproporcionalmente elevado, capaz de alcançar copas de árvores altas.',
            'imagem_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/ae/Brachiosaurus_DB.jpg/1200px-Brachiosaurus_DB.jpg',
            'tipo_cadastro' => 'manual'
        ]);
    }
}
