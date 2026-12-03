<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A parish church and a town hall'],
            [
                'title' => 'A parish church and a town hall',
                'happened_on' => 'The square',
                'place' => 'A named town',
                'summary' => 'Christmas markets in Nuremberg, Strasbourg, and Vienna are different towns with different biscuits.',
                'practice' => 'Name the square.',
                'source' => 'City custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'You are a guest'],
            [
                'title' => 'You are a guest',
                'happened_on' => 'A village feast',
                'place' => 'Europe',
                'summary' => 'A feast has a table plan. Moving a chair can insult a grandparent.',
                'practice' => 'Sit where you are put.',
                'source' => 'Table custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Civil, then church, then a barn'],
            [
                'title' => 'Civil, then church, then a barn',
                'happened_on' => 'Often three rooms',
                'place' => 'Much of Europe',
                'summary' => 'The legal signing may be in the morning and the party at night.',
                'practice' => 'The law is the country\'s. This app does not marry anyone.',
                'source' => 'Wedding custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Lace and wood'],
            [
                'title' => 'Lace and wood',
                'happened_on' => 'A town\'s hand',
                'place' => 'Bruges, Burano, Konjic',
                'summary' => 'Bobbin lace and wood carving are town skills. The pattern is local.',
                'practice' => 'Buy from the workshop, not a sticker that says Europe.',
                'source' => 'Craft towns',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A named social dance'],
            [
                'title' => 'A named social dance',
                'happened_on' => 'One region',
                'place' => 'Europe',
                'summary' => 'A tarantella, a céilí, and a Bavarian zwiefacher are three dances.',
                'practice' => 'Write the name you can demonstrate.',
                'source' => 'Dance custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Christmas is not one day'],
            [
                'title' => 'Christmas is not one day',
                'happened_on' => '24, 25, or 7 January',
                'place' => 'Europe',
                'summary' => 'Many Orthodox churches keep Christmas on 7 January. Western churches keep 25 December. Some families do both.',
                'practice' => 'Ask which morning the gifts are for.',
                'source' => 'Church calendars',
            ]
        );
    }
}
