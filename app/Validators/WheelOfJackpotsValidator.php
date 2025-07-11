<?php

namespace App\Validators;

use App\Contracts\Validators\ValidatorInterface;
use App\Enums\WheelOfJackpotAliases;

/**
 * Class WheelOfJackpotsValidator
 * @namespace App\Validators
 *
 * A validator class for WheelofJackpot model
 * @see \App\Models\WheelOfJackpot
 */
class WheelOfJackpotsValidator implements ValidatorInterface
{
    public static function validators(): array
    {
        return [
            'valid_wheel_alias' => 'validAlias'
        ];
    }

    /**
     * Sanitize the alias before validating
     *
     * @param string|null $alias
     * @return string|null
     */
    public static function prepareData(?string $alias): ?string
    {
        if (empty($alias)) return null;
        return trim(str_replace('_JACKPOT', '', strtoupper($alias)));
    }

    /**
     * Validates that the $value provided is a valid alias
     *
     * @param $attribute
     * @param $value
     * @param $parameters
     * @return bool
     */
    public static function validAlias($attribute, $value, $parameters): bool
    {
        if (!in_array($value, array_column(WheelOfJackpotAliases::cases(), 'value'))) return false;
        return true;
    }

    /**
     * Return the error message corresponding to $key
     *
     * @param string $key
     * @return string
     */
    public static function message(string $key): string
    {
        $allowed = implode(',', array_column(WheelOfJackpotAliases::cases(), 'value'));
        return match ($key) {
            'valid_wheel_alias' => "Alias provided is not valid. Supported aliases are; {$allowed}",
            default             => 'Invalid alias provided.'
        };
    }
}
