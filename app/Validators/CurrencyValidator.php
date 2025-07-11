<?php

namespace App\Validators;

use App\Contracts\Validators\ValidatorInterface;

/**
 * Class CurrencyValidator
 * @namespace App\Validators
 *
 * A validator class to check that currencies specified are valid
 * @todo: Check if currency is supported
 */
class CurrencyValidator implements ValidatorInterface {

    public static function validators() : array {
        return [
            'iso_currency' => 'validISOCurrency'
        ];
    }

    /**
     * @param string|null $currency
     * @return string|null
     */
    public static function prepareData(?string $currency): ?string
    {
        return (empty($currency)) ? null : strtoupper($currency);
    }

    /**
     * Return the error corresponding to the $key provided
     *
     * @param string $key
     * @return string
     */
    public static function message(string $key): string
    {
        return match ($key) {
            'iso_currency'  => 'Currency code provided is not valid. 3-letter ISO currency code required',
            default         => 'Currency code provided is not valid.'
        };

    }

    /**
     * Checks if the currency specified is 3 letters in length
     * Note: This is a quick check and does not completely verify against iso library
     *
     * @param $attribute
     * @param $value
     * @param $parameters
     * @return bool
     */
    public static function validISOCurrency($attribute, $value, $parameters): bool
    {
        return strlen($value) === 3 && preg_match('/^[A-Z]{3}$/', $value) === 1;
    }
}
