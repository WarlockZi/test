<?php

namespace app\service;

use app\model\Product;
use app\model\ProductUnit;
use app\service\Fs\FS;
use JetBrains\PhpStorm\NoReturn;

class HelpersService
{

    private function getArt(string $ar): string
    {
        $art = str_replace(['/', '//', '\\', '\\\\'], '_', $ar);
        return trim(strip_tags($art));
    }

    #[NoReturn] public function saveProductImages(): void
    {
        $products = Product::all();
        $exts     = ['jpg', 'jpeg', 'png', 'webp'];

        foreach ($products as $product) {
            $art = $this->getArt($product->art);
            foreach ($exts as $ext) {
                $path     = FS::resolve(ROOT, env(PIC_PRODUCT));
                $imgName  = $art . '.' . $ext;
                $fullPath = $path . $imgName;
                if (is_readable($fullPath)) {
                    $product->txt = $imgName;
                    $product->save();
                }
            }
        }
    }

    public static function copyUnits()
    {
        $unitables = Product::all();

        foreach ($unitables as $unitable) {
            $prodUnit = ProductUnit::query()
                ->where('product_1s_id', $unitable['1s_id'])
                ->where('unit_id')
                ->whereNull('divider')
                ->get();
            if (!$prodUnit->count()) {
                $model = [
                    'product_1s_id' => $unitable['1s_id'],
                    'unit_id' => $unitable['base_unit'],
                    'is_base' => 1,
                ];
                ProductUnit::create($model);
            } else {
                $f = 1;
            }
        }
        response()->popup('конец');
    }

    public static function clean()
    {
        $products = Product::with('units')
            ->select('id', '1s_id')
            ->get()
            ->toArray();
        foreach ($products as $product) {
            $arr   = [];
            $units = $product['units'];
            foreach ($units as $unit) {
                if ($unit['pivot']['is_base']) continue;
                if (!array_key_exists($unit['id'], $arr,)) {
                    $arr[$unit['id']] = $unit;
                } else {
                    $pu = ProductUnit::where('product_1s_id', $unit['pivot']['product_1s_id'])
                        ->where('id', $unit['pivot']['id'])
                        ->delete();
                }
            }
        }
        response()->popup('конец');
    }

    public static function cleanBase()
    {
        $products = Product::with('units')
            ->select('id', '1s_id')
            ->get()
            ->toArray();
        foreach ($products as $product) {
            $arr   = [];
            $units = $product['units'];
            foreach ($units as $unit) {
                if (!$unit['pivot']['is_base']) continue;
                if (!array_key_exists($unit['id'], $arr,)) {
                    $arr[$unit['id']] = $unit;
                } else {
                    $pu = ProductUnit::where('product_1s_id', $unit['pivot']['product_1s_id'])
                        ->where('id', $unit['pivot']['id'])
                        ->delete();
                }
            }
        }
        response()->popup('конец');
    }

    public static function makeBaseUnitsShippable()
    {
        $products = Product::with('units')
            ->select('id', '1s_id')
            ->get()
            ->toArray();
        foreach ($products as $product) {
            if (count($product['units']) === 1) {
                $unit = $product['units'][0];
                if ($unit['pivot']['is_base'] === 1) {
                    $pu = ProductUnit::query()
                        ->where('product_1s_id', $unit['pivot']['product_1s_id'])
                        ->where('id', $unit['pivot']['id'])
                        ->first();
                    $pu->update(['is_shippable' => 1]);
                }
            }
        }
        response()->popup('конец');
    }


    public static function profile()
    {
        echo xdebug_time_index() . ' сек. <br>';
    }




}