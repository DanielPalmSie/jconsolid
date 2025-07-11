<?php

namespace App\Http\Requests;

use App\Models\Jackpot;
use App\Validators\BrandValidator;
use App\Validators\CurrencyValidator;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class JackpotsGetRequest
 * @namespace App\Http\Requests
 *
 * A class that validates all GET requests in relation to Jackpots models
 * @see /App/Model/Jackpot
 *
 * @property string $network
 * @property string $game_id
 * @property string $brand_name
 * @property string $currency
 */
class JackpotGetRequest extends FormRequest
{

	/**
	 * Determine if the user is authorized to make this request.
	 *
	 * @return bool
	 */
	public function authorize(): bool
	{
		return true;
	}

	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array
	 */
	public function rules(): array
	{
		return [
			'brand_name'    => ['string', 'valid_brand', 'supported_brand'],
			'currency'      => ['string', 'required', 'iso_currency'],
            'network'       => 'nullable|string',
            'jurisdiction'  => 'nullable|string',
            'game_id'       => 'nullable|string'
		];
	}

    /**
     * The error messages returned based on the failed validation rules
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'brand_name.required'           => 'The brand_name is required.',
            'brand_name.string'             => 'The brand_name must be a string.',
            'brand_name.valid_brand'        => BrandValidator::message('valid_brand'),
            'data.*.brand.supported_brand'  => BrandValidator::message('supported_brand'),
            'currency.string'               => 'The currency must be a string.',
            'currency.iso_currency'         => CurrencyValidator::message('iso_currency')
        ];
    }

    /**
     * Clean and sanitize the data before processing
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        BrandValidator::setSupportedBrands(Jackpot::getConfig('supported_on'));

        $this->merge([
            'brand_name'    => BrandValidator::prepareData($this->brand_name),
            'currency'      => CurrencyValidator::prepareData($this->currency)
        ]);
    }
}
