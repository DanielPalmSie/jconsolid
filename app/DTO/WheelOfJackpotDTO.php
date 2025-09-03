<?php

namespace App\DTO;

/**
 * Class WheelOfJackpotDTO
 * @package  App\DTO
 */
class WheelOfJackpotDTO extends RestObject {

    protected array $exposed = [
        'brand'             => 'brand',
        'alias'             => 'alias',
        'currency'          => 'currency',
        'currency_symbol'   => 'getCurrencySymbol',
        'curr_amount'       => 'getFormattedCurrAmount',
        'prev_amount'       => 'getFormattedPrevAmount',
        'image_url'         => 'image_url'
    ];
}
