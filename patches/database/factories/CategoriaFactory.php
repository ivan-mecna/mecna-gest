<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categoria>
 */
class CategoriaFactory extends Factory
{
    private static array $nomi = [
        ['nome' => 'Punte',              'tipo' => 'utensile',    'colore' => '#3B82F6'],
        ['nome' => 'Viti metriche',      'tipo' => 'viteria',     'colore' => '#10B981'],
        ['nome' => 'Dischi abrasivi',    'tipo' => 'consumabile', 'colore' => '#F59E0B'],
        ['nome' => 'Utensili manuali',   'tipo' => 'utensile',    'colore' => '#8B5CF6'],
        ['nome' => 'Oli e lubrificanti', 'tipo' => 'consumabile', 'colore' => '#EF4444'],
    ];

    public function definition(): array
    {
        $item = fake()->randomElement(self::$nomi);

        return [
            'nome'   => $item['nome'],
            'tipo'   => $item['tipo'],
            'colore' => $item['colore'],
        ];
    }
}
