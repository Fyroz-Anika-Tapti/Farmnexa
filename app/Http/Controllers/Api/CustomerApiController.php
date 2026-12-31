<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerApiController extends Controller
{
    public function profile(Request $request)
    {
        return response()->json($this->profileResponse($request->user()));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        $customer = DB::transaction(function () use ($user, $data) {
            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $customer = Customer::where('user_id', $user->id)->first();
            if (!$customer) {
                $customer = Customer::create([
                    'user_id' => $user->id,
                    'customer_code' => 'CUS-' . strtoupper(substr(md5($user->email . $user->id), 0, 10)),
                    'customer_name' => $data['name'],
                    'phone' => $data['phone'] ?? null,
                    'email' => $data['email'],
                    'address' => $data['address'] ?? null,
                    'customer_type' => 'retail',
                    'status' => 'active',
                ]);
            } else {
                $customer->update([
                    'customer_name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'address' => $data['address'] ?? null,
                ]);
            }

            return $customer;
        });

        return response()->json([
            'user' => $user->fresh(),
            'customer' => $customer->fresh(),
        ]);
    }

    public function wishlist(Request $request)
    {
        $currentProducts = collect((new StorefrontApiController())->getStorefrontProducts('All'))
            ->keyBy('id');
        $items = WishlistItem::where('user_id', $request->user()->id)
            ->latest('id')
            ->get()
            ->map(function (WishlistItem $item) use ($currentProducts) {
                $product = $currentProducts->get($item->product_id);
                $available = (bool) $product;
                $stock = $available ? (float) $product['stock'] : 0;

                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'name' => $product['name'] ?? $item->name,
                    'category' => $product['category'] ?? $item->category,
                    'price' => $available ? (float) $product['price'] : (float) $item->price,
                    'stock' => $stock,
                    'unit' => $product['unit'] ?? $item->unit,
                    'image' => $product['image'] ?? $item->image,
                    'description' => $product['description'] ?? $item->description,
                    'available' => $available && $stock > 0,
                ];
            });

        return response()->json(['items' => $items]);
    }

    public function addWishlist(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|string|max:191',
        ]);
        $product = collect((new StorefrontApiController())->getStorefrontProducts('All'))
            ->firstWhere('id', $data['product_id']);

        if (!$product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        $customer = Customer::where('user_id', $request->user()->id)->first();
        $item = WishlistItem::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'product_id' => $data['product_id'],
            ],
            [
                'customer_id' => $customer?->id,
                'name' => $product['name'],
                'category' => $product['category'] ?? null,
                'price' => (float) $product['price'],
                'stock' => (float) $product['stock'],
                'unit' => $product['unit'] ?? null,
                'image' => $product['image'] ?? null,
                'description' => $product['description'] ?? null,
            ]
        );

        return response()->json([
            'item' => $this->wishlistItemResponse($item, $product),
        ], 201);
    }

    public function removeWishlist(Request $request, string $productId)
    {
        $deleted = WishlistItem::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Wishlist item not found.'], 404);
        }

        return response()->json(['message' => 'Removed from wishlist.']);
    }

    private function profileResponse(User $user): array
    {
        $customer = Customer::where('user_id', $user->id)->first();
        if (!$customer) {
            $customer = Customer::create([
                'user_id' => $user->id,
                'customer_code' => 'CUS-' . strtoupper(substr(md5($user->email . $user->id), 0, 10)),
                'customer_name' => $user->name,
                'email' => $user->email,
                'customer_type' => 'retail',
                'status' => 'active',
            ]);
        }

        return [
            'user' => $user,
            'customer' => $customer,
        ];
    }

    private function wishlistItemResponse(WishlistItem $item, array $product): array
    {
        return [
            'id' => $item->id,
            'product_id' => $item->product_id,
            'name' => $product['name'],
            'category' => $product['category'] ?? null,
            'price' => (float) $product['price'],
            'stock' => (float) $product['stock'],
            'unit' => $product['unit'] ?? null,
            'image' => $product['image'] ?? null,
            'description' => $product['description'] ?? null,
            'available' => (float) $product['stock'] > 0,
        ];
    }
}
