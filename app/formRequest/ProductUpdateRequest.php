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
            'changemultiplier' => [
                'id' => 'required|string',
                'prevUnitId' => 'required|string',
                'nextUnitId' => 'required|string',
            ],
            'changeunit' => [
                'productId' => 'required|string',
                'unitId' => 'required|string',
                'divider' => 'required|string',
                'multiplier' => 'required|string',
                'price' => 'required|string',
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
            'changemultiplier' => [
                'productId.required' => 'требуется product.id',
                'prevUnitId.required' => 'требуется старый unit.id',
                'nextUnitId.required' => 'требуется новый unit.id',
            ],
            'changeunit' => [
                'productId.required' => 'требуется product.id',
                'unitId.required' => 'требуется unit.id',
                'divider.required' => 'требуется число делителя',
                'multiplier.required' => 'требуется  число множителя',
                'price.required' => 'требуется цена',
            ],
        };

    }
    public function authorize(): bool
    {
        return AuthService::getUser()->isAdmin();
    }

}