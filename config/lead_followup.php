<?php

/*
|--------------------------------------------------------------------------
| Lead follow-up WhatsApp messages (Meta templates)
|--------------------------------------------------------------------------
|
| Sent by `php artisan send:lead-followup`, scheduled daily in
| app/Console/Kernel.php.
|
| The key of each entry in "days" is the number of days after the lead was
| added (2 = N+2: lead added on the 21st, message goes on the 23rd).
|
| template : approved Meta template name, per lead language. While it is null
|            nothing is sent for that day and language.
| params   : template variables {{1}}, {{2}}, ... in order. Allowed values:
|            name, vehicle, salesman_name, salesman_mobile. Empty = static template.
|
*/

return [
    'days' => [
        2 => [
            'template' => ['english' => 'ampere_battery_technology_day2_english_v4', 'gujarati' => 'ampere_battery_technology_day2_gujarati_v2'],
            'params' => [],
        ],
        5 => [
            'template' => ['english' => 'ampere_battery_life_warranty_day5_english_v3', 'gujarati' => 'ampere_battery_life_warranty_day5_gujarati_v3'],
            'params' => [],
        ],
        10 => [
            'template' => ['english' => 'ampere_test_ride_followup_day10_english_v2', 'gujarati' => 'ampere_test_ride_followup_day10_gujarati_v2'],
            'params' => [],
        ],
    ],

];
