<?php

namespace App\Validators;

use App\Contracts\Validators\ValidatorInterface;
use App\Enums\Brands;

/**
 * Class BrandValidator
 * @namespace App\Validators
 *
 * A validator class to check that brand names specified are valid and
 * supported by this microservice
 *
 * @see /App/Contracts/Constants/Brands
 */
class BrandValidator implements ValidatorInterface {

    private static array $supported = [];

    /**
     * Get a list of supported brands
     * @see Brands
     *
     * @return array
     */
    public static function getSupportedBrands(): array
    {
        return self::$supported;
    }

    public static function setSupportedBrands(array $brands): void
    {
        self::$supported = $brands;
    }

    public static function validators() : array
    {
        return [
            'valid_brand'       => 'isValidBrand',
            'supported_brand'   => 'isSupportedBrand'
        ];
    }

    /**
     * @param string|null $brand
     * @return string|null
     */
    public static function prepareData(?string $brand): ?string
    {
        return (empty($brand)) ? null : trim(strtolower($brand));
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
            'valid_brand'       => 'Brand specified is not a valid',
            'supported_brand'   => 'Brand specified is not supported. Supported options are: ' . implode(', ', self::getSupportedBrands()),
            default             => 'Brand specified is invalid'
        };

    }

    /**
     * Checks if the brand specified is a valid brand
     *
     * @param $attribute
     * @param $value
     * @param $parameters
     * @return bool
     */
    public static function isValidBrand($attribute, $value, $parameters): bool
    {
        return (is_string($value) && in_array($value, array_column(Brands::cases(), 'value')));
    }

    /**
     * Checks if the $value supplied is a supported brand
     *
     * @param $attribute
     * @param $value
     * @param $parameters
     * @return bool
     */
    public static function isSupportedBrand($attribute, $value, $parameters): bool
    {
        return is_string($value) && in_array($value, self::getSupportedBrands());
    }
}
