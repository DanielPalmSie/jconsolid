<?php


namespace App\Http\Requests;

use App\Models\WheelOfJackpot;
use App\Validators\BrandValidator;
use App\Validators\CurrencyValidator;
use App\Validators\WheelOfJackpotsValidator;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class WheelOfJackpotsGetRequest
 * @namespace App\Http\Requests
 *
 * A class that validates all GET requests in relation to WheelOfJackpots models
 * @see /App/Model/WheelOfJackpot
 *
 * @property ?string $alias
 * @property string $currency
 * @property string $brand
 */
class WheelOfJackpotsGetRequest extends FormRequest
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
			'alias'     => ['nullable', 'string', 'valid_wheel_alias'],
			'brand'     => ['string', 'valid_brand', 'supported_brand'],
			'currency'  => ['string', 'iso_currency']
		];
	}

    /**
     * The error messages returned based on the failed validation rules
     * @see WheelOfJackpotsPOSTRequest::rules()
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'alias.required'            => 'The alias is required.',
            'alias.string'              => 'The alias must be a string.',
            'alias.valid_wheel_alias'   => WheelOfJackpotsValidator::message('valid_wheel_alias'),
            'brand.required'            => 'The brand is required.',
            'brand.string'              => 'The brand must be a string.',
            'brand.valid_brand'         => BrandValidator::message('valid_brand'),
            'brand.supported_brand'     => BrandValidator::message('supported_brand'),
            'currency.string'           => 'The currency must be a string.',
            'currency.iso_currency'     => CurrencyValidator::message('iso_currency')
        ];
    }

    /**
     * Clean and sanitize the data before processing
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        BrandValidator::setSupportedBrands(WheelOfJackpot::getConfig('supported_on'));

        $this->merge([
            'alias'     => WheelOfJackpotsValidator::prepareData($this->alias),
            'brand'     => BrandValidator::prepareData($this->brand),
            'currency'  => CurrencyValidator::prepareData($this->currency)
        ]);
    }
}
