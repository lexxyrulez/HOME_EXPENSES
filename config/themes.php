<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Seasonal Themes
    |--------------------------------------------------------------------------
    |
    | The first theme whose dates include today is shown to everyone. Dates are
    | inclusive: "from" and "to" repeat every year (month-day), while "starts"
    | lists the first day for each year. The Eid dates are estimates, so correct
    | them here once the moon is sighted and add further years after 2031.
    | Easter is calculated and runs from Good Friday to Easter Monday.
    |
    */

    'eid-al-fitr' => [
        'starts' => ['2027-03-09', '2028-02-26', '2029-02-14', '2030-02-04', '2031-01-24'],
        'days' => 4,
        'greeting' => 'Eid Mubarak',
        'translation' => 'Blessed Eid',
        'main' => '#0b5d3b',
        'accent' => '#e6bb45',
        'page' => '#f0f8f2',
        'icons' => ['crescent', 'lantern', 'stars'],
        'logo' => 'crescent',
    ],

    'eid-al-adha' => [
        'starts' => ['2027-05-16', '2028-05-05', '2029-04-24', '2030-04-13', '2031-04-02'],
        'days' => 4,
        'greeting' => 'Eid Mubarak',
        'translation' => 'Blessed Eid',
        'main' => '#0d4f5c',
        'accent' => '#dfb85c',
        'page' => '#eff7f7',
        'icons' => ['mosque', 'crescent', 'stars'],
        'logo' => 'crescent',
    ],

    'easter' => [
        'easter' => true,
        'greeting' => 'Heri ya Pasaka',
        'translation' => 'Happy Easter',
        'main' => '#6b4c9a',
        'accent' => '#f6d65b',
        'page' => '#f8f4fc',
        'icons' => ['egg', 'flower', 'sunrise'],
        'logo' => 'egg',
    ],

    'new-year' => [
        'from' => '12-27',
        'to' => '01-06',
        'greeting' => 'Heri ya Mwaka Mpya',
        'translation' => 'Happy New Year',
        'main' => '#14213d',
        'accent' => '#e8b93f',
        'page' => '#f2f4fa',
        'icons' => ['firework', 'midnight', 'sparkle'],
        'logo' => 'sparkle',
    ],

    'valentines' => [
        'from' => '02-10',
        'to' => '02-14',
        'greeting' => 'Heri ya Siku ya Wapendanao',
        'translation' => 'Happy Valentine\'s Day',
        'main' => '#a61e4d',
        'accent' => '#ff9dbb',
        'page' => '#fff2f5',
        'icons' => ['heart', 'love-letter', 'rose'],
        'logo' => 'heart',
    ],

    'union-day' => [
        'from' => '04-24',
        'to' => '04-26',
        'greeting' => 'Heri ya Siku ya Muungano',
        'translation' => 'Happy Union Day',
        'main' => '#005f86',
        'accent' => '#fcd116',
        'page' => '#eff8fc',
        'icons' => ['flag', 'joined-rings', 'star'],
        'logo' => 'star',
    ],

    'saba-saba' => [
        'from' => '07-05',
        'to' => '07-07',
        'greeting' => 'Heri ya Saba Saba',
        'translation' => 'Happy Saba Saba',
        'main' => '#b8400e',
        'accent' => '#ffc24a',
        'page' => '#fff6ee',
        'icons' => ['bunting', 'market-stall', 'basket'],
        'logo' => 'basket',
    ],

    'nane-nane' => [
        'from' => '08-06',
        'to' => '08-08',
        'greeting' => 'Heri ya Nane Nane',
        'translation' => 'Happy Farmers\' Day',
        'main' => '#3f6b1f',
        'accent' => '#f0c04a',
        'page' => '#f7f9ec',
        'icons' => ['maize', 'leaf', 'sun'],
        'logo' => 'maize',
    ],

    'independence-day' => [
        'from' => '12-07',
        'to' => '12-09',
        'greeting' => 'Heri ya Siku ya Uhuru',
        'translation' => 'Happy Independence Day',
        'main' => '#14592b',
        'accent' => '#fcd116',
        'page' => '#f1f9f2',
        'icons' => ['flag', 'uhuru-torch', 'star'],
        'logo' => 'star',
    ],

    'christmas' => [
        'from' => '12-10',
        'to' => '12-26',
        'greeting' => 'Krismasi Njema',
        'translation' => 'Merry Christmas',
        'main' => '#a3192b',
        'accent' => '#f0c356',
        'page' => '#fcf6f3',
        'icons' => ['tree', 'snowflake', 'gift'],
        'logo' => 'santa-hat',
        'snow' => true,
    ],

];
