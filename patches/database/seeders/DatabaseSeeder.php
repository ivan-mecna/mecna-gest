<?php

namespace Database\Seeders;

use App\Models\Articolo;
use App\Models\Categoria;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── 1. Utenti fissi ─────────────────────────────────────────────────

        User::create([
            'name'     => 'Amministratore',
            'email'    => 'admin@officina.it',
            'password' => Hash::make('password'),
            'ruolo'    => 'admin',
            'attivo'   => true,
        ]);

        User::create([
            'name'     => 'Ufficio Acquisti',
            'email'    => 'ufficio@officina.it',
            'password' => Hash::make('password'),
            'ruolo'    => 'ufficio',
            'attivo'   => true,
        ]);

        User::create([
            'name'     => 'Mario Rossi',
            'email'    => 'operatore1@officina.it',
            'password' => Hash::make('password'),
            'ruolo'    => 'operatore',
            'attivo'   => true,
        ]);

        User::create([
            'name'     => 'Giuseppe Verdi',
            'email'    => 'operatore2@officina.it',
            'password' => Hash::make('password'),
            'ruolo'    => 'operatore',
            'attivo'   => true,
        ]);

        // ─── 2. Categorie ────────────────────────────────────────────────────

        $catIds = [];
        $categorieData = [
            ['nome' => 'Punte',              'tipo' => 'utensile',    'colore' => '#3B82F6'],
            ['nome' => 'Viti metriche',      'tipo' => 'viteria',     'colore' => '#10B981'],
            ['nome' => 'Dischi abrasivi',    'tipo' => 'consumabile', 'colore' => '#F59E0B'],
            ['nome' => 'Utensili manuali',   'tipo' => 'utensile',    'colore' => '#8B5CF6'],
            ['nome' => 'Oli e lubrificanti', 'tipo' => 'consumabile', 'colore' => '#EF4444'],
        ];
        foreach ($categorieData as $cat) {
            $catIds[] = Categoria::create($cat)->id;
        }
        [$idPunte, $idViti, $idDischi, $idUtensili, $idOli] = $catIds;

        // ─── 3. Articoli (30 record) ─────────────────────────────────────────

        $articoli = [
            // Punte
            ['codice' => 'PU-0001', 'descrizione' => 'Punta HSS Ø3mm',             'id_categoria' => $idPunte,    'unita_misura' => 'pz',    'giacenza_attuale' => 45,  'giacenza_minima' => 10,  'giacenza_ottimale' => 50,  'posizione' => 'Scaffale A1'],
            ['codice' => 'PU-0002', 'descrizione' => 'Punta HSS Ø5mm',             'id_categoria' => $idPunte,    'unita_misura' => 'pz',    'giacenza_attuale' => 8,   'giacenza_minima' => 10,  'giacenza_ottimale' => 40,  'posizione' => 'Scaffale A1'],
            ['codice' => 'PU-0003', 'descrizione' => 'Punta HSS Ø8mm',             'id_categoria' => $idPunte,    'unita_misura' => 'pz',    'giacenza_attuale' => 3,   'giacenza_minima' => 5,   'giacenza_ottimale' => 25,  'posizione' => 'Scaffale A2'],
            ['codice' => 'PU-0004', 'descrizione' => 'Punta HSS Ø10mm',            'id_categoria' => $idPunte,    'unita_misura' => 'pz',    'giacenza_attuale' => 20,  'giacenza_minima' => 5,   'giacenza_ottimale' => 20,  'posizione' => 'Scaffale A2'],
            ['codice' => 'PU-0005', 'descrizione' => 'Punta HSS Ø12mm',            'id_categoria' => $idPunte,    'unita_misura' => 'pz',    'giacenza_attuale' => 2,   'giacenza_minima' => 3,   'giacenza_ottimale' => 15,  'posizione' => 'Scaffale A3'],
            ['codice' => 'PU-0006', 'descrizione' => 'Punta per muratura Ø6mm',    'id_categoria' => $idPunte,    'unita_misura' => 'pz',    'giacenza_attuale' => 12,  'giacenza_minima' => 5,   'giacenza_ottimale' => 20,  'posizione' => 'Scaffale A3'],
            // Viti metriche
            ['codice' => 'VI-0001', 'descrizione' => 'Vite M4x10 inox',            'id_categoria' => $idViti,     'unita_misura' => 'pz',    'giacenza_attuale' => 150, 'giacenza_minima' => 50,  'giacenza_ottimale' => 200, 'posizione' => 'Scaffale B1'],
            ['codice' => 'VI-0002', 'descrizione' => 'Vite M6x20 inox',            'id_categoria' => $idViti,     'unita_misura' => 'pz',    'giacenza_attuale' => 80,  'giacenza_minima' => 50,  'giacenza_ottimale' => 200, 'posizione' => 'Scaffale B1'],
            ['codice' => 'VI-0003', 'descrizione' => 'Dado M8 acciaio',            'id_categoria' => $idViti,     'unita_misura' => 'pz',    'giacenza_attuale' => 40,  'giacenza_minima' => 50,  'giacenza_ottimale' => 150, 'posizione' => 'Scaffale B2'],
            ['codice' => 'VI-0004', 'descrizione' => 'Rondella M6',                'id_categoria' => $idViti,     'unita_misura' => 'pz',    'giacenza_attuale' => 200, 'giacenza_minima' => 100, 'giacenza_ottimale' => 500, 'posizione' => 'Scaffale B2'],
            ['codice' => 'VI-0005', 'descrizione' => 'Vite M10x30 testa esagono',  'id_categoria' => $idViti,     'unita_misura' => 'pz',    'giacenza_attuale' => 25,  'giacenza_minima' => 30,  'giacenza_ottimale' => 100, 'posizione' => 'Scaffale B3'],
            ['codice' => 'VI-0006', 'descrizione' => 'Vite M3x8 testa piana',      'id_categoria' => $idViti,     'unita_misura' => 'pz',    'giacenza_attuale' => 300, 'giacenza_minima' => 100, 'giacenza_ottimale' => 500, 'posizione' => 'Scaffale B3'],
            // Dischi abrasivi
            ['codice' => 'DA-0001', 'descrizione' => 'Disco abrasivo Ø115 gr.60',  'id_categoria' => $idDischi,   'unita_misura' => 'pz',    'giacenza_attuale' => 15,  'giacenza_minima' => 10,  'giacenza_ottimale' => 30,  'posizione' => 'Scaffale C1'],
            ['codice' => 'DA-0002', 'descrizione' => 'Disco abrasivo Ø115 gr.120', 'id_categoria' => $idDischi,   'unita_misura' => 'pz',    'giacenza_attuale' => 5,   'giacenza_minima' => 10,  'giacenza_ottimale' => 30,  'posizione' => 'Scaffale C1'],
            ['codice' => 'DA-0003', 'descrizione' => 'Disco da taglio Ø125 metallo','id_categoria' => $idDischi,  'unita_misura' => 'pz',    'giacenza_attuale' => 20,  'giacenza_minima' => 5,   'giacenza_ottimale' => 20,  'posizione' => 'Scaffale C2'],
            ['codice' => 'DA-0004', 'descrizione' => 'Carta abrasiva 230x280 gr.80','id_categoria' => $idDischi,  'unita_misura' => 'pz',    'giacenza_attuale' => 3,   'giacenza_minima' => 10,  'giacenza_ottimale' => 50,  'posizione' => 'Scaffale C2'],
            ['codice' => 'DA-0005', 'descrizione' => 'Spazzola metallica Ø100',    'id_categoria' => $idDischi,   'unita_misura' => 'pz',    'giacenza_attuale' => 8,   'giacenza_minima' => 3,   'giacenza_ottimale' => 10,  'posizione' => 'Scaffale C3'],
            // Utensili manuali
            ['codice' => 'UM-0001', 'descrizione' => 'Cacciavite piatto 6x150',    'id_categoria' => $idUtensili, 'unita_misura' => 'pz',    'giacenza_attuale' => 6,   'giacenza_minima' => 3,   'giacenza_ottimale' => 10,  'posizione' => 'Scaffale D1'],
            ['codice' => 'UM-0002', 'descrizione' => 'Cacciavite Philips PH2',     'id_categoria' => $idUtensili, 'unita_misura' => 'pz',    'giacenza_attuale' => 2,   'giacenza_minima' => 3,   'giacenza_ottimale' => 8,   'posizione' => 'Scaffale D1'],
            ['codice' => 'UM-0003', 'descrizione' => 'Chiave inglese reg. 250mm',  'id_categoria' => $idUtensili, 'unita_misura' => 'pz',    'giacenza_attuale' => 4,   'giacenza_minima' => 2,   'giacenza_ottimale' => 5,   'posizione' => 'Scaffale D2'],
            ['codice' => 'UM-0004', 'descrizione' => 'Martello da 500g',           'id_categoria' => $idUtensili, 'unita_misura' => 'pz',    'giacenza_attuale' => 3,   'giacenza_minima' => 2,   'giacenza_ottimale' => 5,   'posizione' => 'Scaffale D2'],
            ['codice' => 'UM-0005', 'descrizione' => 'Pinza a becchi lunghi',      'id_categoria' => $idUtensili, 'unita_misura' => 'pz',    'giacenza_attuale' => 5,   'giacenza_minima' => 2,   'giacenza_ottimale' => 6,   'posizione' => 'Scaffale D3'],
            ['codice' => 'UM-0006', 'descrizione' => 'Metro a nastro 5m',          'id_categoria' => $idUtensili, 'unita_misura' => 'pz',    'giacenza_attuale' => 1,   'giacenza_minima' => 2,   'giacenza_ottimale' => 5,   'posizione' => 'Scaffale D3'],
            ['codice' => 'UM-0007', 'descrizione' => 'Livella a bolla 60cm',       'id_categoria' => $idUtensili, 'unita_misura' => 'pz',    'giacenza_attuale' => 3,   'giacenza_minima' => 1,   'giacenza_ottimale' => 4,   'posizione' => 'Scaffale D4'],
            // Oli e lubrificanti
            ['codice' => 'OL-0001', 'descrizione' => 'Olio lubrificante univ. 500ml', 'id_categoria' => $idOli, 'unita_misura' => 'litri', 'giacenza_attuale' => 2.5, 'giacenza_minima' => 2,   'giacenza_ottimale' => 10,  'posizione' => 'Scaffale E1'],
            ['codice' => 'OL-0002', 'descrizione' => 'Grasso al litio 400g',       'id_categoria' => $idOli,     'unita_misura' => 'kg',    'giacenza_attuale' => 0.8, 'giacenza_minima' => 1,   'giacenza_ottimale' => 5,   'posizione' => 'Scaffale E1'],
            ['codice' => 'OL-0003', 'descrizione' => 'Olio da taglio 1L',          'id_categoria' => $idOli,     'unita_misura' => 'litri', 'giacenza_attuale' => 3,   'giacenza_minima' => 2,   'giacenza_ottimale' => 10,  'posizione' => 'Scaffale E2'],
            ['codice' => 'OL-0004', 'descrizione' => 'Sgrassante spray 400ml',     'id_categoria' => $idOli,     'unita_misura' => 'pz',    'giacenza_attuale' => 4,   'giacenza_minima' => 3,   'giacenza_ottimale' => 10,  'posizione' => 'Scaffale E2'],
            ['codice' => 'OL-0005', 'descrizione' => 'Pasta lubrificante ceramica 150g', 'id_categoria' => $idOli, 'unita_misura' => 'pz', 'giacenza_attuale' => 1,   'giacenza_minima' => 2,   'giacenza_ottimale' => 5,   'posizione' => 'Scaffale E3'],
            ['codice' => 'OL-0006', 'descrizione' => 'WD-40 400ml',                'id_categoria' => $idOli,     'unita_misura' => 'pz',    'giacenza_attuale' => 6,   'giacenza_minima' => 3,   'giacenza_ottimale' => 10,  'posizione' => 'Scaffale E3'],
        ];

        foreach ($articoli as $art) {
            Articolo::create(array_merge($art, ['attivo' => true]));
        }

        // ─── 4. Movimenti (50 record) ────────────────────────────────────────
        // Usa INSERT diretto per bypassare l'evento del modello durante il seed

        $utentiIds   = User::pluck('id')->toArray();
        $articoliAll = Articolo::select('id', 'giacenza_attuale')->get();

        $causaliCarico  = ['Acquisto fornitore', 'Reso da officina', 'Inventario iniziale', 'Rettifica inventario'];
        $causaliScarico = ['Utilizzo lavorazione', 'Scarico consumo', 'Rettifica inventario', 'Prelievo operatore'];

        $movimentiInsert = [];
        for ($i = 0; $i < 50; $i++) {
            $tipo     = rand(0, 1) ? 'carico' : 'scarico';
            $art      = $articoliAll->random();
            $quantita = round(mt_rand(1, 50) / 10, 3);
            $causali  = $tipo === 'carico' ? $causaliCarico : $causaliScarico;

            $movimentiInsert[] = [
                'id_articolo'  => $art->id,
                'id_utente'    => $utentiIds[array_rand($utentiIds)],
                'tipo'         => $tipo,
                'quantita'     => $quantita,
                'giacenza_post'=> (float) $art->giacenza_attuale,
                'causale'      => $causali[array_rand($causali)],
                'id_ordine'    => null,
                'note'         => null,
                'created_at'   => now()->subDays(rand(0, 90))->subHours(rand(0, 23)),
                'updated_at'   => now(),
            ];
        }

        DB::table('movimenti')->insert($movimentiInsert);
    }
}
