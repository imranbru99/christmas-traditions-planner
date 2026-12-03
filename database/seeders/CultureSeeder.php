<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Christmas Eve dinner'],
            [
                'title' => 'Christmas Eve dinner',
                'happened_on' => '24 December',
                'place' => 'Poland and elsewhere',
                'summary' => 'A meatless vigil meal in many Polish houses, with an empty place set.',
                'practice' => 'The empty place is for a guest or for the absent. Ask before you sit there.',
                'source' => 'Polish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Thirteen desserts and a bûche'],
            [
                'title' => 'Thirteen desserts and a bûche',
                'happened_on' => 'Provençal and French tables',
                'place' => 'France',
                'summary' => 'Provence keeps a set of desserts. A yule log is a different French table.',
                'practice' => 'Do not merge the menus.',
                'source' => 'French custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'St Lucia'],
            [
                'title' => 'St Lucia',
                'happened_on' => '13 December',
                'place' => 'Sweden',
                'summary' => 'White gowns, candles, saffron buns.',
                'practice' => 'Schools often use battery candles.',
                'source' => 'Swedish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Befana'],
            [
                'title' => 'Befana',
                'happened_on' => '6 January',
                'place' => 'Italy',
                'summary' => 'Sweets from an old woman on Epiphany.',
                'practice' => 'Italian, not a second Santa.',
                'source' => 'Italian custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Día de Reyes'],
            [
                'title' => 'Día de Reyes',
                'happened_on' => '6 January',
                'place' => 'Spain',
                'summary' => 'The Kings bring the gifts. Parades are often on the 5th.',
                'practice' => 'Spanish custom.',
                'source' => 'Spanish custom',
            ]
        );
    }
}
