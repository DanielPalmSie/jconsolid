<?php

namespace Tests\Traits;

use App\Enums\WheelOfJackpotAliases;
use App\Models\WheelOfJackpot;

trait WheelOfJackpotsTestData {

    /**
     * Helper function to create test data
     *
     * @param array $replace
     * @return array
     */
    function makePostData(array $replace = []): array
    {
        $data = [
            'alias' => WheelOfJackpotAliases::MEGA->value,
            'brand' => WheelOfJackpot::getConfig('supported_on')[0],
            'currency' => 'EUR',
            'curr_amount' => $this->getRandomAmount(),
            'image_url' => 'https://placehold.co/275x97.png'
        ];

        return [array_merge($data, $replace)];
    }

    /**
     * Helper function to create test data
     *
     * @param string $url
     * @param array $replace
     * @return string
     */
    function makeGetURL(string $url, array $replace = []): string
    {
        $data = array_merge([
            'alias'         => WheelOfJackpotAliases::MEGA->value,
            'brand'         => WheelOfJackpot::getConfig('supported_on')[0],
            'currency'      => 'EUR'
        ], $replace);

        return $url . '?' . http_build_query($data);
    }
}
