<?php

namespace app\formRequest;


use app\formRequest\baseFormRequests\FormRequest2;
use app\service\AuthService\AuthService;

class ProductUpdateRequest extends FormRequest2
{

    public function rules(): array
    {
        $uri = str_replace('/adminsc/product/', '', $this->getRequestUri());

        return match ($uri) {
            'changeisshippable' => [
                'productId' => 'required|string',
                'unitId' => 'required|numeric',
                'isShippable' => 'required|numeric',
            ],
            'changeunit' => [
                'productId' => 'required|string',
                'prevUnitId' => 'required|string',
                'nextUnitId' => 'required|string',
            ],
            'changemultiplier' => [
                'productId' => 'required|string',
                'unitId' => 'required|string',
                'divider' => 'sometimes|nullable|int',
                'multiplier' => 'sometimes|nullable|int',
                'price' => 'required|numeric',
            ],
        };
    }

    public function messages(): array
    {
        $uri = str_replace('/adminsc/product/', '', $this->getRequestUri());

        return match ($uri) {
            'changeisshippable' => [
                'productId.required' => 'требуется product.id',
                'unitId.required' => 'требуется unit.id',
                'isShippable.required' => 'требуется product_unit.is_shippable',
            ],
            'changeunit' => [
                'productId.required' => 'требуется product.id',
                'prevUnitId.required' => 'требуется старый unit.id',
                'nextUnitId.required' => 'требуется новый unit.id',
            ],
            'changemultiplier' => [
                'productId.required' => 'требуется product.id',
                'productId.string' => 'product.sid не строка',

                'unitId.required' => 'требуется unit.id',
                'unitId.string' => 'unit.id не строка',

                'divider.required' => 'требуется число делителя',
                'divider.string' => 'делитель не число',

                'multiplier.required' => 'требуется  число множителя',
                'multiplier.string' => 'множитель не число',

                'price.required' => 'требуется цена',
                'price.numeric' => 'цена не число',
            ],
        };

    }
    public function authorize(): bool
    {
        return AuthService::getUser()->isAdmin();
    }

}