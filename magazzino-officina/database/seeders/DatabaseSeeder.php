<?php

namespace Database\Seeders;

use App\Models\Articolo;
use App\Models\Categoria;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Utenti per ruolo
        User::firstOrCreate(['email' => 'admin@mecna.it'], [
            'name'     => 'Admin MECNA',
            'password' => Hash::make('password'),
            'ruolo'    => 'admin',
            'attivo'   => true,
        ]);

        User::firstOrCreate(['email' => 'ufficio@mecna.it'], [
            'name'     => 'Ufficio Acquisti',
            'password' => Hash::make('password'),
            'ruolo'    => 'ufficio',
            'attivo'   => true,
        ]);

        User::firstOrCreate(['email' => 'operatore@mecna.it'], [
            'name'     => 'Mario Rossi',
            'password' => Hash::make('password'),
            'ruolo'    => 'operatore',
            'attivo'   => true,
        ]);

        // Categorie di esempio
        $categorie = [
            ['nome' => 'Viteria e bulloneria', 'tipo' => 'materiale', 'colore' => '#6b7280'],
            ['nome' => 'Guarnizioni e OR',     'tipo' => 'materiale', 'colore' => '#3b82f6'],
            ['nome' => 'Lubrificanti',          'tipo' => 'consumabile','colore' => '#f59e0b'],
            ['nome' => 'Utensili manuali',      'tipo' => 'utensile',  'colore' => '#ef4444'],
            ['nome' => 'Utensili elettrici',    'tipo' => 'utensile',  'colore' => '#8b5cf6'],
            ['nome' => 'Materiale elettrico',   'tipo' => 'materiale', 'colore' => '#22c55e'],
        ];

        foreach ($categorie as $cat) {
            Categoria::firstOrCreate(['nome' => $cat['nome']], [
                'slug'   => Str::slug($cat['nome']),
                'tipo'   => $cat['tipo'],
                'colore' => $cat['colore'],
            ]);
        }

        // Articoli di esempio
        $catViteria   = Categoria::where('nome', 'Viteria e bulloneria')->first();
        $catGuarniz   = Categoria::where('nome', 'Guarnizioni e OR')->first();
        $catLubr      = Categoria::where('nome', 'Lubrificanti')->first();
        $catUtManuali = Categoria::where('nome', 'Utensili manuali')->first();

        $articoli = [
            ['codice'=>'VIT-M6-30',   'descrizione'=>'Vite M6x30 testa cilindrica',  'id_categoria'=>$catViteria->id,   'unita_misura'=>'pz',  'scorta_minima'=>50,  'scorta_ottimale'=>200, 'giacenza'=>120, 'posizione'=>'A1-S1'],
            ['codice'=>'VIT-M8-50',   'descrizione'=>'Vite M8x50 testa esagonale',   'id_categoria'=>$catViteria->id,   'unita_misura'=>'pz',  'scorta_minima'=>30,  'scorta_ottimale'=>100, 'giacenza'=>15,  'posizione'=>'A1-S2'],
            ['codice'=>'DAD-M6',      'descrizione'=>'Dado esagonale M6',             'id_categoria'=>$catViteria->id,   'unita_misura'=>'pz',  'scorta_minima'=>100, 'scorta_ottimale'=>300, 'giacenza'=>0,   'posizione'=>'A1-S3'],
            ['codice'=>'GUA-OR-15',   'descrizione'=>'OR diametro 15mm NBR',         'id_categoria'=>$catGuarniz->id,   'unita_misura'=>'pz',  'scorta_minima'=>20,  'scorta_ottimale'=>50,  'giacenza'=>45,  'posizione'=>'B2-S1'],
            ['codice'=>'LUB-MOBIL5W', 'descrizione'=>'Olio motore 5W30 (litri)',     'id_categoria'=>$catLubr->id,      'unita_misura'=>'lt',  'scorta_minima'=>5,   'scorta_ottimale'=>20,  'giacenza'=>8,   'posizione'=>'C3-S1'],
            ['codice'=>'CHI-COM-13',  'descrizione'=>'Chiave combinata 13mm',         'id_categoria'=>$catUtManuali->id, 'unita_misura'=>'pz',  'scorta_minima'=>2,   'scorta_ottimale'=>5,   'giacenza'=>3,   'posizione'=>'D4-S1'],
            ['codice'=>'CHI-COM-17',  'descrizione'=>'Chiave combinata 17mm',         'id_categoria'=>$catUtManuali->id, 'unita_misura'=>'pz',  'scorta_minima'=>2,   'scorta_ottimale'=>5,   'giacenza'=>4,   'posizione'=>'D4-S1'],
        ];

        foreach ($articoli as $art) {
            Articolo::firstOrCreate(['codice' => $art['codice']], $art + ['attivo' => true]);
        }
    }
}
