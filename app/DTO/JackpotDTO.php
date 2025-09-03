<?php

namespace App\DTO;

use App\Models\Jackpot;
use App\Services\FileExistsService;
use Symfony\Component\HttpFoundation\Response;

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
     * @param array|null $filters
     * @return bool
     */
    public function canExpose(?array $filters = null): bool
    {
        /** @var Jackpot $obj */
        $obj = $this->getObj();
        $try = 3;

        if ($obj->amount <= 0) {
            return false;
        }

        if (empty($filters['skip_image_validation'])) {
            do {
                $code = FileExistsService::getFileResponseCode($obj->getC2ImageUrl());
                if ($code == Response::HTTP_TOO_MANY_REQUESTS) {
                    // Hit rate limits, sleep and try again
                    usleep(200000 * $try * 1.5);
                    $try++;
                } else if ($code == Response::HTTP_NOT_FOUND) {
                    // Image doesn't exist, just move on
                    return false;
                } else if ($code > 199 && $code < 300) {
                    // Image exists, all good
                    return true;
                }
            } while ($try < 3);
        }

        return false;
    }
}
