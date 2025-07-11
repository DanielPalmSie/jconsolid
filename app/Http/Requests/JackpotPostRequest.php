<?php


namespace App\Http\Requests;

use App\Models\Jackpot;
use App\Validators\BrandValidator;
use App\Validators\CurrencyValidator;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class JackpotPostRequest
 * @package App\Http\Requests
 */
class JackpotPostRequest extends FormRequest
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
            'data.*.brand_name'     => ['string', 'valid_brand', 'supported_brand'],
			'data.*.micro_jps_id'   => ['required', 'integer'],
			'data.*.game_img_url'   => ['required', 'string'],
			'data.*.game_name'      => ['required', 'string'],
			'data.*.amount'         => ['numeric', 'min:0'],
            'data.*.currency'       => ['required', 'string', 'iso_currency'],
			'data.*.network'        => ['required', 'string'],
			'data.*.game_id'        => 'nullable|string',
			'data.*.jurisdiction'   => ['required', 'string']
		];
	}

    /**
     * The error messages returned based on the failed validation rules
     * @see JackpotPostRequest::rules()
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'data.*.brand_name.required'        => 'The brand_name is required.',
            'data.*.brand_name.string'          => 'The brand_name must be a string.',
            'data.*.brand_name.valid_brand'     => BrandValidator::message('valid_brand'),
            'data.*.brand_name.supported_brand' => BrandValidator::message('supported_brand'),
            'data.*.micro_jps_id.required'      => 'The micro_jps_id is required.',
            'data.*.micro_jps_id.integer'       => 'The micro_jps_id must be an integer.',
            'data.*.game_img_url.required'      => 'The game_img_url is required.',
            'data.*.game_img_url.string'        => 'The game_img_url must be a string.',
            'data.*.game_name.required'         => 'The game_name is required.',
            'data.*.game_name.string'           => 'The game_name must be a string.',
            'data.*.currency.required'          => 'The currency is required.',
            'data.*.currency.string'            => 'The currency must be a string.',
            'data.*.currency.iso_currency'      => CurrencyValidator::message('iso_currency'),
            'data.*.amount.required'            => 'The amount is required.',
            'data.*.amount.numeric'             => 'The amount must be a numeric.',
            'data.*.amount.min'                 => 'The amount must be at least 0.',
            'data.*.network.required'           => 'The network is required.',
            'data.*.network.string'             => 'The network must be a string.',
            'data.*.jurisdiction.required'      => 'The jurisdiction is required.',
            'data.*.jurisdiction.string'        => 'The jurisdiction must be a string.'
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

        $params = $this->all();

        if (isset($params['data']) && is_array($params['data'])) {
            foreach ($params['data'] as $i => $item) {
                $params['data'][$i]['brand_name']   = BrandValidator::prepareData($item['brand_name'] ?? null);
                $params['data'][$i]['currency']     = CurrencyValidator::prepareData($item['currency'] ?? null);
            }

            $this->merge(['data' => $params['data']]);
        }
    }
}
