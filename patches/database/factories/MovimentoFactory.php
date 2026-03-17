<?php

namespace Database\Factories;

use App\Models\Articolo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movimento>
 *
 * NOTA: il model event 'creating' aggiorna la giacenza_attuale dell'articolo.
 * Usare questa factory SOLO in test; per il seeder usare \DB::table()->insert().
 */
class MovimentoFactory extends Factory
{
    private static array $causali = [
        'carico'  => ['Acquisto fornitore', 'Reso da officina', 'Inventario iniziale', 'Rettifica inventario'],
        'scarico' => ['Utilizzo lavorazione', 'Scarico consumo', 'Rettifica inventario', 'Prelievo operatore'],
    ];

    public function definition(): array
    {
        $tipo = fake()->randomElement(['carico', 'scarico']);

        return [
            'id_articolo' => Articolo::inRandomOrder()->first()?->id ?? Articolo::factory(),
            'id_utente'   => User::inRandomOrder()->first()?->id ?? User::factory(),
            'tipo'        => $tipo,
            'quantita'    => fake()->randomFloat(3, 0.1, 10),
            'giacenza_post' => 0, // calcolato dall'evento creating del model
            'causale'     => fake()->randomElement(self::$causali[$tipo]),
            'id_ordine'   => null,
            'note'        => fake()->boolean(20) ? fake()->sentence() : null,
        ];
    }
}
