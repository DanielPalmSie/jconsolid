<?php


namespace App\Http\Requests;

use App\Models\WheelOfJackpot;
use App\Validators\BrandValidator;
use App\Validators\CurrencyValidator;
use App\Validators\WheelOfJackpotsValidator;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class WheelOfJackpotsPOSTRequest
 * @namespace App\Http\Requests
 *
 * A class that validates all POST requests in relation to WheelOfJackpots models
 * @see /App/Model/WheelOfJackpot
 */
class WheelOfJackpotsPOSTRequest extends FormRequest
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
			'data'                  => 'required|array',
			'data.*.alias'          => ['string', 'valid_wheel_alias'],
			'data.*.brand'          => ['string', 'valid_brand', 'supported_brand'],
			'data.*.currency'       => ['string', 'iso_currency'],
			'data.*.prev_amount'    => ['numeric', 'nullable', 'min:0'],
			'data.*.curr_amount'    => ['numeric', 'min:0'],
			'data.*.image_url'      => 'nullable|string'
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
            'data.*.alias.required'             => 'The alias is required.',
            'data.*.alias.string'               => 'The alias must be a string.',
            'data.*.alias.valid_wheel_alias'    => WheelOfJackpotsValidator::message('valid_wheel_alias'),
            'data.*.brand.required'             => 'The brand is required.',
            'data.*.brand.string'               => 'The brand must be a string.',
            'data.*.brand.valid_brand'          => BrandValidator::message('valid_brand'),
            'data.*.brand.supported_brand'      => BrandValidator::message('supported_brand'),
            'data.*.currency.required'          => 'The currency is required.',
            'data.*.currency.string'            => 'The currency must be a string.',
            'data.*.currency.iso_currency'      => CurrencyValidator::message('iso_currency'),
            'data.*.prev_amount.required'       => 'The prev_amount is required.',
            'data.*.prev_amount.numeric'        => 'The prev_amount must be a numeric.',
            'data.*.prev_amount.min'            => 'The prev_amount must be at least 0.',
            'data.*.curr_amount.required'       => 'The curr_amount is required.',
            'data.*.curr_amount.numeric'        => 'The curr_amount must be a numeric.',
            'data.*.curr_amount.min'            => 'The curr_amount must be at least 0.'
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

        $params = $this->all();

        if (isset($params['data']) && is_array($params['data'])) {
            foreach ($params['data'] as $i => $item) {
                $params['data'][$i]['alias']    = WheelOfJackpotsValidator::prepareData($item['alias'] ?? null);
                $params['data'][$i]['brand']    = BrandValidator::prepareData($item['brand'] ?? null);
                $params['data'][$i]['currency'] = CurrencyValidator::prepareData($item['currency'] ?? null);
            }

            $this->merge([
                'data' => $params['data']
            ]);
        }
    }
}
