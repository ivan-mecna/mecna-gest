<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Articolo>
 */
class ArticoloFactory extends Factory
{
    public function definition(): array
    {
        $ottimale = (float) fake()->randomFloat(3, 10, 100);
        $minima   = round($ottimale * 0.20, 3);

        // 30% degli articoli sotto soglia
        $attuale = fake()->boolean(30)
            ? fake()->randomFloat(3, 0, $minima)
            : fake()->randomFloat(3, $minima, $ottimale * 1.2);

        $attuale = round($attuale, 3);

        return [
            'codice'           => strtoupper(fake()->unique()->bothify('??-####')),
            'descrizione'      => ucfirst(fake()->words(3, true)),
            'id_categoria'     => Categoria::inRandomOrder()->first()?->id ?? Categoria::factory(),
            'unita_misura'     => fake()->randomElement(['pz', 'kg', 'mt', 'litri', 'confezione']),
            'giacenza_attuale' => $attuale,
            'giacenza_minima'  => $minima,
            'giacenza_ottimale'=> $ottimale,
            'posizione'        => fake()->boolean(70)
                ? 'Scaffale ' . strtoupper(fake()->randomLetter()) . fake()->randomDigitNotNull()
                : null,
            'fornitore'        => fake()->boolean(60) ? fake()->company() : null,
            'codice_fornitore' => fake()->boolean(50) ? 'FOR-' . fake()->numerify('####') : null,
            'note'             => fake()->boolean(20) ? fake()->sentence() : null,
            'attivo'           => true,
        ];
    }
}
