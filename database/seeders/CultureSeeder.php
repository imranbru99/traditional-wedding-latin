<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Pan de muerto'],
            [
                'title' => 'Pan de muerto',
                'happened_on' => 'Late October',
                'place' => 'Mexico',
                'summary' => 'A bread for the ofrenda, with bone-shaped pieces of dough.',
                'practice' => 'Bakeries publish their date. Do not ice it like a birthday cake unless the bakery does.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hallacas and pasteles'],
            [
                'title' => 'Hallacas and pasteles',
                'happened_on' => 'Christmas weeks',
                'place' => 'Venezuela and Puerto Rico',
                'summary' => 'Both are leaf-wrapped dough. The filling and the leaf are not the same.',
                'practice' => 'Name the island or the country.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Son, samba, and cumbia'],
            [
                'title' => 'Son, samba, and cumbia',
                'happened_on' => 'Three dances',
                'place' => 'Cuba, Brazil, the Caribbean coast',
                'summary' => 'Son is Cuban. Samba is Brazilian. Cumbia has Colombian and other coastal histories.',
                'practice' => 'One playlist line, one country.',
                'source' => 'Music history',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The rabbit and the jaguar'],
            [
                'title' => 'The rabbit and the jaguar',
                'happened_on' => 'For children',
                'place' => 'A public telling',
                'summary' => 'Many Indigenous and mestizo stories warn a clever animal. Tell one you can source to a people.',
                'practice' => 'Name the people. Do not invent a myth and call it Maya.',
                'source' => 'Story ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A pollera and a huipil'],
            [
                'title' => 'A pollera and a huipil',
                'happened_on' => 'Worn by someone',
                'place' => 'Andes and Mesoamerica',
                'summary' => 'A pollera is a full skirt with a region. A huipil is a woven blouse with a community\'s pattern.',
                'practice' => 'Do not buy a sacred pattern as a beach dress.',
                'source' => 'Dress custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A greeting in context'],
            [
                'title' => 'A greeting in context',
                'happened_on' => 'Buenos días is not enough',
                'place' => 'The language of the house',
                'summary' => 'Spanish, Portuguese, Guaraní, Quechua, Kreyòl, and Nahuatl are all spoken in this region.',
                'practice' => 'Write the language on the card.',
                'source' => 'Everyday speech',
            ]
        );
    }
}
