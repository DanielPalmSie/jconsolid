<?php

return [
    \App\Models\Jackpot::class => [
        'expiry_time'   => time() - (60 * 60 * 0.5), // 30 minutes
        'supported_on'  => [\App\Enums\Brands::MEGARICHES->value]
    ],

    \App\Models\WheelOfJackpot::class => [
        'expiry_time'   => time() - (60 * 60 * 24 * 14), // 14 days
        'supported_on'  => [\App\Enums\Brands::MRVEGAS->value]
    ]
];
