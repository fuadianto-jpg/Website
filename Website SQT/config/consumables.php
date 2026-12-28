<?php

// Sample inventory. The English specification and aerosol SDS for each SKU
// come from https://www.mr-chemie.de/en/downloads/.
return [
    'mr-79' => [
        'code' => 'MR 79',
        'name' => 'AMS solvent remover',
        'method' => 'Penetrant testing',
        'description' => 'A fast-drying ketone-based cleaner for surface preparation and removal of excess penetrant.',
        'sample_stock' => 24,
    ],
    'mr-68-c' => [
        'code' => 'MR 68 C',
        'name' => 'Red and fluorescent penetrant',
        'method' => 'Penetrant testing',
        'description' => 'A dual-purpose penetrant for revealing surface-breaking discontinuities.',
        'sample_stock' => 36,
    ],
    'mr-70' => [
        'code' => 'MR 70',
        'name' => 'White developer',
        'method' => 'Penetrant testing',
        'description' => 'A quick-drying white developer that draws penetrant out of surface openings to reveal indications.',
        'sample_stock' => 18,
    ],
    'mr-72' => [
        'code' => 'MR 72',
        'name' => 'White contrast paint',
        'method' => 'Magnetic particle inspection',
        'description' => 'A white background coating that makes dark magnetic particle indications easier to see.',
        'sample_stock' => 12,
    ],
    'mr-76-f' => [
        'code' => 'MR 76 F',
        'name' => 'Fluorescent magnetic suspension',
        'method' => 'Magnetic particle inspection',
        'description' => 'A suspension of fluorescent magnetic particles for inspecting ferromagnetic components under UV-A light.',
        'sample_stock' => 20,
    ],
];
