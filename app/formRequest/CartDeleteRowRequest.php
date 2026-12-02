<?php

namespace app\formRequest;

use app\formRequest\baseFormRequests\FormRequest2;

class CartDeleteRowRequest extends FormRequest2
{

    public function rules(): array
    {
        return [
            'order_id' => 'sometimes|string',
            'product_1s_id' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'order_id.string' => 'order_id должно быть строкой',

            'product_1s_id.required' => 'Требуется поле product_1s_id',
            'product_1s_id.string' => 'product_1s_id должно быть строкой',
        ];
    }
    public function authorize(): bool
    {
        return !empty($this->json('phpSession'));
    }
}