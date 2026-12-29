<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\Departement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TerritoireSeeder extends Seeder
{
    public function run(): void
    {
        $territoires = [

            'Dakar' => [
                'Dakar', 'Guédiawaye', 'Pikine',
                'Rufisque', 'Keur Massar',
            ],

            'Diourbel' => [
                'Bambey', 'Diourbel', 'Mbacké',
            ],

            'Fatick' => [
                'Fatick', 'Foundiougne', 'Gossas',
            ],

            'Kaffrine' => [
                'Birkelane', 'Kaffrine',
                'Koungheul', 'Malem Hodar',
            ],

            'Kaolack' => [
                'Guinguinéo', 'Kaolack', 'Nioro',
            ],

            'Kédougou' => [
                'Kédougou', 'Salémata', 'Saraya',
            ],

            'Kolda' => [
                'Kolda', 'Médina Yoro Foulah', 'Vélingara',
            ],

            'Louga' => [
                'Kébémer', 'Linguère', 'Louga',
            ],

            'Matam' => [
                'Kanel', 'Matam', 'Ranérou',
            ],

            'Saint-Louis' => [
                'Dagana', 'Podor', 'Saint-Louis',
            ],

            'Sédhiou' => [
                'Bounkiling', 'Goudomp', 'Sédhiou',
            ],

            'Tambacounda' => [
                'Bakel', 'Goudiry',
                'Koumpentoum', 'Tambacounda',
            ],

            'Thiès' => [
                'Mbour', 'Thiès', 'Tivaouane',
            ],

            'Ziguinchor' => [
                'Bignona', 'Oussouye', 'Ziguinchor',
            ],

        ];

        DB::transaction(function () use ($territoires) {

            foreach ($territoires as $nomRegion => $departements) {

                $region = Region::firstOrCreate([
                    'nom' => $nomRegion,
                ]);

                foreach ($departements as $nomDepartement) {

                    Departement::firstOrCreate([
                        'region_id' => $region->id,
                        'nom' => $nomDepartement,
                    ]);

                }

            }

        });

        $this->command->info(
            'Import terminé : '
            . Region::count()
            . ' régions et '
            . Departement::count()
            . ' départements.'
        );
    }
}