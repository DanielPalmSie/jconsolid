<?php

namespace Tests\Traits;

use App\Models\Jackpot;

trait JackpotsTestData {

    /**
     * Helper function to create test data
     *
     * @param array $replace
     * @return array
     */
    function makePostData(array $replace = []): array
    {
        $data = [
            'brand_name'    => Jackpot::getConfig('supported_on')[0],
            'micro_jps_id'  => 100,
            'game_name'     => 'test game',
            'game_img_url'  => 'https://placehold.co/275x97.png',
            'amount'        => $this->getRandomAmount(),
            'currency'      => 'EUR',
            'network'       => 'play',
            'jurisdiction'  => 'MT'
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
            'brand_name'    => Jackpot::getConfig('supported_on')[0],
            'currency'      => 'EUR'
        ], $replace);

        return $url . '?' . http_build_query($data);
    }
}
