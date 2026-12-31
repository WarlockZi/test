<?php

namespace app\formRequest;


use app\formRequest\baseFormRequests\FormRequest2;

class CartAddRequest extends FormRequest2
{
    public function rules(): array
    {
        return [
            'count' => 'required|string',
            'unit_id' => 'required|string',
            'product_1s_id' => 'required|string',
            'order_id' => 'sometimes|nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'count.required' => 'count is required',
            'count.string' => 'count is to be string',

            'unit_id.required' => 'unit_id is required',
            'unit_id.string' => 'unit_id is to be string',

            'product_1s_id.required' => 'product_1s_id is required',
            'product_1s_id.string' => 'product_1s_id is to be string',

            'order_id.sometimes' => 'order_id is sometimes',
            'order_id.string' => 'order_id is to be string',
        ];
    }

}