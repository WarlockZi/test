<?php

namespace app\service\Product;

use app\model\Product;
use app\model\ProductUnit;
use app\service\Image\ProductMainImage;
use app\service\Router\IRequest;
use JetBrains\PhpStorm\NoReturn;

class ProductService
{

    public function __construct()
    {

    }

    public function notFound($product): void
    {
        response()->view('product.notFound',
            compact('product'),
            404);
    }

    public function saveMainImageOld(array $validated){
        $product = Product::where('1s_id', $validated['productSId'])->first();

        $productMainImage = new ProductMainImage($product, $validated['file']);
        $productMainImage->save();
        $main_im = $productMainImage->getImageFileName();

        return [$main_im, $product];

    }

    public function saveMainImage(array $validated): string
    {
        [$main_image, $product] = $this->saveMainImageOld($validated);
        $product->ownProperties->update(['main_image' => $main_image]);
        return $product->main_image;
    }

    public function changeUnit(array $req): void
    {
        $productId   = $req['id'];
        $prevId      = $req['prevUnitId'];
        $nextId      = $req['nextUnitId'];
        $productUnit = ProductUnit::query()
            ->where([
                'product_1s_id' => $productId,
                'unit_id' => $prevId,
            ])
            ->first();
        if (!$productUnit && $prevId === "0") {
            ProductUnit::create([
                'product_1s_id' => $productId,
                'unit_id' => $nextId,
            ]);
            response()->popup('единица добавлена');
        }

        if ($nextId === "0") {
            $productUnit->delete();
            response()->popup('единица удалена');

        }
        if ($prevId !== "0" && $nextId !== "0") {
            $productUnit->update(['unit_id' => $nextId]);
            response()->popup('единица изменена');
        }
        response()->popup('единица не найдена');

    }
    public function Changeisshippable(array $req): void
    {
        $productId   = $req['id'];
        $prevId      = $req['prevUnitId'];
        $nextId      = $req['nextUnitId'];
        $productUnit = ProductUnit::query()
            ->where([
                'product_1s_id' => $productId,
                'unit_id' => $prevId,
            ])
            ->first();
        if (!$productUnit && $prevId === "0") {
            ProductUnit::create([
                'product_1s_id' => $productId,
                'unit_id' => $nextId,
            ]);
            response()->popup('единица добавлена');
        }

        if ($nextId === "0") {
            $productUnit->delete();
            response()->popup('единица удалена');

        }
        if ($prevId !== "0" && $nextId !== "0") {
            $productUnit->update(['unit_id' => $nextId]);
            response()->popup('единица изменена');
        }
        response()->popup('единица не найдена');

    }
    public function changeUnitPrice(array $req): void
    {
        $product = Product::find($req['productId']);
        try {
            $product->units()
                ->where('unit_id', $req['unitId'])
                ->first()->pivot->update([
                    'price' => $req['price'],
                    'divider' => $req['divider'],
                    'multiplier' => $req['multiplier']
                ]);
            response()->json(['popup' => 'Изменен']);
        } catch (Throwable $exception) {
            response()->json(['popup' => 'цена единицы не поменялась. Ошибка']);
        }

    }

    public function deleteUnit(IRequest $req): void
    {
        try {
            $productId = $req['pivot']['product_id'];
            $unitId    = $req['morphed']['old_id'];
            ProductUnit::where('product_1s_id', $productId)
                ->where('unit_id', $unitId)
                ->delete();
            response()->json(['popup' => 'удален', 'ok' => 'ok']);
        } catch (\Throwable $exception) {
            response()->popup('не удален');
        }
    }

    #[NoReturn]
    public function changeVal(IRequest $req): void
    {
        $product = Product::find($req['product_id']);
        $newVal  = $req['morphed']['new_id'];
        $oldVal  = $req['morphed']['old_id'];

        if (!$oldVal) {
            $product->values()->attach($newVal);
            exit(json_encode(['popup' => 'Добавлен']));

        } else if (!$newVal) {
            $product->values()->detach($oldVal);
            exit(json_encode(['popup' => 'Удален']));

        } else {
            if ($newVal === $oldVal) exit(json_encode(['popup' => 'Одинаковые значения']));
            $product->values()->detach($oldVal);
            $product->values()->attach($newVal);
            exit(json_encode(['popup' => 'Поменян']));
        }
    }
}