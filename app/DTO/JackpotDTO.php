<?php

namespace App\DTO;

use App\Models\Jackpot;

/**
 * Class JackpotDTO
 * @package  App\DTO
 */
class JackpotDTO extends RestObject {

    protected array $exposed = [
        'brand_name'        =>  'brand_name',
        'game_img_url'      =>  'game_img_url',
        'game_img_url_c2'   => 'getC2ImageUrl',
        'game_name'         =>  'game_name',
        'game_id'           =>  'game_id',
        'jurisdiction'      =>  'jurisdiction',
        'amount'            =>  'getJackpotAmount',
        'currency'          =>  'currency',
        'network'           =>  'network',
        'currency_symbol'   =>  'getCurrencySymbol'
    ];

	/**
	 * JackpotDTO constructor.
	 *
	 * @param Jackpot $jackpot
	 */
	public function __construct(Jackpot $jackpot) {
		parent::__construct($jackpot);
	}
}
