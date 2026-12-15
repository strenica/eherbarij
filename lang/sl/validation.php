<?php

return [
    'required' => 'Polje :attribute je obvezno.',
    'email' => 'Vnesite veljaven e-naslov.',
    'string' => 'Polje :attribute mora biti besedilo.',
    'max' => [
        'string' => 'Polje :attribute je lahko dolgo največ :max znakov.',
    ],
    'min' => [
        'string' => 'Polje :attribute mora imeti vsaj :min znakov.',
    ],
    'confirmed' => 'Gesli se ne ujemata.',
    'unique' => 'Ta :attribute je že zaseden.',
    'exists' => 'Izbrani :attribute ne obstaja.',
    'in' => 'Izbrana vrednost polja :attribute ni veljavna.',
    'date' => 'Polje :attribute mora biti veljaven datum.',
    'before_or_equal' => 'Polje :attribute ne sme biti v prihodnosti.',
    'numeric' => 'Polje :attribute mora biti število.',
    'boolean' => 'Polje :attribute mora biti da ali ne.',

    'attributes' => [
        'name' => 'ime',
        'email' => 'e-pošta',
        'password' => 'geslo',
        'nickname' => 'ime rastline',
        'location' => 'mesto',
        'acquired_on' => 'datum',
        'action' => 'opravilo',
        'happened_on' => 'datum',
        'note' => 'opomba',
        'title' => 'naslov',
        'body' => 'besedilo',
        'plant_id' => 'rastlina',
        'reason' => 'obrazložitev',
        'role' => 'vloga',
    ],
];
