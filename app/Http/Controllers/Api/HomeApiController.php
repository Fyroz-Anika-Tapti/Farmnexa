<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\StorefrontApiController;

class HomeApiController extends Controller
{
    public function index()
    {
        $productData = collect(
            (new StorefrontApiController())->getStorefrontProducts()
        );

        $featured = $productData->where('featured', true)->take(2)->values();
        if ($featured->count() < 2) {
            $featured = $productData->take(2)->values();
        }

        $slides = $featured->map(function (array $product) {
            return [
                'title' => $product['name'],
                'subtitle' => 'Fresh From Our Farm',
                'description' => 'Quality ' . strtolower($product['category']) . ' products directly from our farm.',
                'image' => $product['image'],
                'button_text' => 'Shop Now',
            ];
        });

        return response()->json([
            'products' => $productData,
            'categories' => $productData->pluck('category')->filter()->unique()->values(),
            'slides' => $slides,
            'offers' => [
                ['subtitle' => 'Fresh from our farm', 'title' => 'Dairy Products', 'discount' => 'Fresh', 'image' => '/electro/img/product-1.png'],
                ['subtitle' => 'Healthy and nutritious', 'title' => 'Poultry & Eggs', 'discount' => 'Best', 'image' => '/electro/img/product-2.png'],
            ],
        ]);
    }

}
