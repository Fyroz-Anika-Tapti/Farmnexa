<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\Customer;
use App\Models\EggProduction;
use App\Models\Farm;
use App\Models\InventoryItem;
use App\Models\MilkProcessing;
use App\Models\MilkProduction;
use App\Models\PoultryBatch;
use App\Models\PoultrySale;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceLine;
use App\Models\SalesInvoiceStatusHistory;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;
use App\Services\OrderStockService;

class OrderApiController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        $result = DB::transaction(function () use ($data) {
            $user = \App\Models\User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $customer = Customer::whereNull('user_id')
                ->where(function ($query) use ($data) {
                    $query->where('email', $data['email']);
                    if (!empty($data['phone'])) {
                        $query->orWhere('phone', $data['phone']);
                    }
                })
                ->lockForUpdate()
                ->first();

            if ($customer) {
                $customer->update([
                    'user_id' => $user->id,
                    'customer_name' => $data['name'],
                    'phone' => $data['phone'] ?? $customer->phone,
                    'email' => $data['email'],
                    'address' => $data['address'] ?? $customer->address,
                    'status' => 'active',
                ]);
            } else {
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
            }

            return ['user' => $user, 'customer' => $customer];
        });

        $token = $result['user']->createToken('vue-storefront')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $result['user'],
            'customer' => $result['customer'],
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $key = Str::lower($data['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json(['message' => 'Too many login attempts. Please try again later.'], 429);
        }

        $user = \App\Models\User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($key, 60);
            return response()->json(['message' => 'Invalid email or password.'], 422);
        }

        RateLimiter::clear($key);

        $customer = Customer::where('user_id', $user->id)->first();
        if (!$customer) {
            $customer = Customer::whereNull('user_id')
                ->where('email', $user->email)
                ->lockForUpdate()
                ->first();
            if ($customer) {
                $customer->update(['user_id' => $user->id]);
            }
        }

        return response()->json([
            'token' => $user->createToken('vue-storefront')->plainTextToken,
            'user' => $user,
            'customer' => $customer,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:100',
            'address' => 'required|string',
            'notes' => 'nullable|string',
            'payment_method' => 'required|string|in:Cash on Delivery,Online Payment',
            'shipping_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ]);

        $shipping = (float) ($data['shipping_amount'] ?? 0);
        $discount = (float) ($data['discount_amount'] ?? 0);

        $invoice = DB::transaction(function () use ($request, $data, $shipping, $discount) {
            $authenticatedUser = $request->user('sanctum');
            $storefront = (new StorefrontApiController())->getStorefrontProducts();
            $catalog = collect($storefront)->keyBy('id');
            $subtotal = 0;
            $lineSnapshots = [];

            foreach ($data['items'] as $submittedItem) {
                $product = $catalog->get((string) $submittedItem['id']);
                $quantity = (float) $submittedItem['quantity'];

                if (!$product) {
                    throw new \RuntimeException('A product in your cart is no longer available.');
                }

                if ($quantity > (float) $product['stock']) {
                    throw new \RuntimeException(
                        'Only ' . $product['stock'] . ' ' . $product['unit'] . ' of ' .
                        $product['name'] . ' is available.'
                    );
                }

                $lineTotal = round($quantity * (float) $product['price'], 2);
                $subtotal += $lineTotal;
                $lineSnapshots[] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'image' => $product['image'],
                    'quantity' => $quantity,
                    'unit' => $product['unit'],
                    'unit_price' => (float) $product['price'],
                    'line_total' => $lineTotal,
                    'cost_price' => 0,
                    'product_type' => $product['category'],
                ];
            }

            if ($discount > $subtotal) {
                throw new \RuntimeException('Discount cannot exceed the order subtotal.');
            }

            $customer = null;
            if ($authenticatedUser) {
                $customer = Customer::where('user_id', $authenticatedUser->id)->lockForUpdate()->first();
            }
            if (!$customer && !empty($data['email'])) {
                $candidate = Customer::where('email', $data['email'])->lockForUpdate()->first();
                if (
                    $candidate &&
                    (!$candidate->user_id ||
                        ($authenticatedUser && (int) $candidate->user_id === (int) $authenticatedUser->id))
                ) {
                    $customer = $candidate;
                }
            }
            if (!$customer) {
                $candidate = Customer::where('phone', $data['phone'])->lockForUpdate()->first();
                if (
                    $candidate &&
                    (!$candidate->user_id ||
                        ($authenticatedUser && (int) $candidate->user_id === (int) $authenticatedUser->id))
                ) {
                    $customer = $candidate;
                }
            }

            if ($customer) {
                $customer->update([
                    'customer_name' => $data['name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'] ?? $customer->email,
                    'address' => $data['address'],
                    'status' => 'active',
                    'user_id' => $authenticatedUser?->id ?: $customer->user_id,
                ]);
            } else {
                $customer = Customer::create([
                    'user_id' => $authenticatedUser?->id,
                    'customer_code' => 'CUS-' . strtoupper(substr(md5(($data['email'] ?? '') . $data['phone'] . microtime()), 0, 10)),
                    'customer_name' => $data['name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'] ?? null,
                    'address' => $data['address'],
                    'customer_type' => 'retail',
                    'status' => 'active',
                ]);
            }

            $farm = Farm::where('status', 'active')->first();
            if (!$farm) {
                throw new \RuntimeException('No active farm is configured.');
            }

            $lastInvoice = SalesInvoice::lockForUpdate()->latest('id')->first();
            $invoiceNumber = 'SP-' . date('Ymd') . '-' . str_pad(($lastInvoice ? $lastInvoice->id + 1 : 1), 5, '0', STR_PAD_LEFT);
            $total = round($subtotal + $shipping - $discount, 2);

            $duplicate = SalesInvoice::where('customer_id', $customer->id)
                ->where('created_at', '>=', now()->subMinutes(5))
                ->where('order_status', '!=', 'Cancelled')
                ->where('total_amount', $total)
                ->where('shipping_address', $data['address'])
                ->where('customer_phone', $data['phone'])
                ->where('payment_method', $data['payment_method'])
                ->with('lines')
                ->latest('created_at')
                ->get()
                ->first(function (SalesInvoice $candidate) use ($lineSnapshots) {
                    $existingLines = $candidate->lines->map(fn (SalesInvoiceLine $line) => [
                        'name' => $line->product_name ?: $line->product?->product_name,
                        'quantity' => (float) $line->quantity,
                        'unit_price' => (float) $line->unit_price,
                    ])->sortBy('name')->values()->all();
                    $submittedLines = collect($lineSnapshots)->map(fn (array $line) => [
                        'name' => $line['name'],
                        'quantity' => (float) $line['quantity'],
                        'unit_price' => (float) $line['unit_price'],
                    ])->sortBy('name')->values()->all();
                    return $existingLines === $submittedLines;
                });
            if ($duplicate) {
                return $duplicate;
            }

            $invoice = SalesInvoice::create([
                'farm_id' => $farm->id,
                'customer_id' => $customer->id,
                'invoice_number' => $invoiceNumber,
                'invoice_date' => now()->toDateString(),
                'due_date' => now()->toDateString(),
                'subtotal' => $subtotal,
                'tax_amount' => 0,
                'discount_amount' => $discount,
                'shipping_amount' => $shipping,
                'total_amount' => $total,
                'paid_amount' => 0,
                'due_amount' => $total,
                'status' => 'unpaid',
                'order_status' => 'Order Placed',
                'payment_method' => $data['payment_method'],
                'shipping_address' => $data['address'],
                'customer_phone' => $data['phone'],
                'notes' => $data['notes'] ?? null,
                'created_by' => $authenticatedUser?->id,
            ]);

            foreach ($lineSnapshots as $line) {
                SalesInvoiceLine::create([
                    'sales_invoice_id' => $invoice->id,
                    'product_id' => null,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'line_total' => $line['line_total'],
                    'cost_price' => $line['cost_price'],
                    'notes' => null,
                    'product_name' => $line['name'],
                    'product_image' => $line['image'],
                    'product_unit' => $line['unit'],
                    'product_type' => $line['product_type'],
                ]);

                $this->deductStock($line['id'], (float) $line['quantity'], $invoice, $data);
            }

            SalesInvoiceStatusHistory::create([
                'sales_invoice_id' => $invoice->id,
                'status' => 'Order Placed',
                'notes' => 'Order placed by customer.',
                'created_by' => $authenticatedUser?->id,
            ]);

            $customer->increment('current_balance', $total);

            return $invoice;
        });

        return response()->json([
            'message' => 'Order placed successfully.',
            'order' => $this->orderResponse($invoice),
        ], 201);
    }

    private function deductStock(string $id, float $quantity, SalesInvoice $invoice, array $customerData): void
    {
        app(OrderStockService::class)->deduct($id, $quantity);
    }

    public function myOrders(Request $request)
    {
        $customer = Customer::where('user_id', $request->user()->id)->first();
        if (!$customer) {
            return response()->json(['orders' => []]);
        }

        $orders = SalesInvoice::where('customer_id', $customer->id)
            ->with(['lines', 'statusHistory'])
            ->latest('invoice_date')
            ->latest('id')
            ->get();

        return response()->json([
            'orders' => $orders->map(fn (SalesInvoice $order) => $this->orderResponse($order)),
        ]);
    }

    public function show(Request $request, SalesInvoice $salesInvoice)
    {
        if ($request->user()) {
            $customer = Customer::where('user_id', $request->user()->id)->first();
            if (!$customer || $salesInvoice->customer_id !== $customer->id) {
                return response()->json(['message' => 'Order not found.'], 404);
            }
        }

        $salesInvoice = SalesInvoice::with(['lines', 'statusHistory'])->findOrFail($salesInvoice->id);
        return response()->json(['order' => $this->orderResponse($salesInvoice)]);
    }

    public function updateStatus(Request $request, SalesInvoice $salesInvoice)
    {
        $user = $request->user();
        $isAdmin = $user && ($user->hasRole('admin') || $user->hasRole('super-admin') || $user->hasRole('Super Admin'));

        if (!$isAdmin) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $data = $request->validate([
            'status' => 'required|string|in:Order Placed,Order Confirmed,Processing,Packed,Shipped,Out for Delivery,Delivered,Cancelled',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($salesInvoice, $data, $user) {
            $salesInvoice = SalesInvoice::lockForUpdate()->findOrFail($salesInvoice->id);
            $oldStatus = $salesInvoice->order_status;
            $stockService = app(OrderStockService::class);
            if ($data['status'] === 'Cancelled' && $oldStatus !== 'Cancelled') {
                $stockService->restoreInvoice($salesInvoice);
                $salesInvoice->customer?->decrement('current_balance', (float) $salesInvoice->due_amount);
            } elseif ($oldStatus === 'Cancelled' && $data['status'] !== 'Cancelled') {
                $stockService->deductInvoice($salesInvoice);
                $salesInvoice->customer?->increment('current_balance', (float) $salesInvoice->due_amount);
            }
            $salesInvoice->update(['order_status' => $data['status']]);
            SalesInvoiceStatusHistory::create([
                'sales_invoice_id' => $salesInvoice->id,
                'status' => $data['status'],
                'notes' => $data['notes'] ?? null,
                'created_by' => $user->id,
            ]);
        });

        $salesInvoice->load(['lines', 'statusHistory']);
        return response()->json(['order' => $this->orderResponse($salesInvoice)]);
    }

    private function orderResponse(SalesInvoice $invoice): array
    {
        $invoice->loadMissing(['lines', 'statusHistory']);

        $trackingSteps = [
            'Order Placed',
            'Order Confirmed',
            'Processing',
            'Packed',
            'Shipped',
            'Out for Delivery',
            'Delivered',
        ];

        $history = $invoice->statusHistory->map(fn (SalesInvoiceStatusHistory $item) => [
            'status' => $item->status,
            'notes' => $item->notes,
            'created_at' => $item->created_at?->toIso8601String(),
        ]);

        $frontendStatus = $invoice->statusHistory->last()?->status ?: $invoice->order_status;
        $currentIndex = array_search($frontendStatus, $trackingSteps, true);
        $cancelled = $frontendStatus === 'Cancelled';

        $timeline = $cancelled
            ? [['status' => 'Cancelled', 'completed' => true, 'current' => true, 'date' => $history->last()['created_at'] ?? null]]
            : collect($trackingSteps)->map(function (string $status, int $index) use ($currentIndex, $history) {
                $update = $history->firstWhere('status', $status);
                return [
                    'status' => $status,
                    'completed' => $currentIndex !== false && $index < $currentIndex,
                    'current' => $currentIndex !== false && $index === $currentIndex,
                    'date' => $update['created_at'] ?? null,
                ];
            })->values()->all();

        return [
            'id' => $invoice->id,
            'order_number' => $invoice->invoice_number,
            'order_date' => $invoice->invoice_date?->toIso8601String(),
            'status' => $frontendStatus,
            'payment_method' => $invoice->payment_method,
            'subtotal' => (float) $invoice->subtotal,
            'shipping_amount' => (float) $invoice->shipping_amount,
            'discount_amount' => (float) $invoice->discount_amount,
            'total_amount' => (float) $invoice->total_amount,
            'paid_amount' => (float) $invoice->paid_amount,
            'due_amount' => (float) $invoice->due_amount,
            'payment_status' => $invoice->status,
            'shipping_address' => $invoice->shipping_address,
            'customer_phone' => $invoice->customer_phone,
            'notes' => $invoice->notes,
            'items' => $invoice->lines->map(fn (SalesInvoiceLine $line) => [
                'name' => $line->product_name ?: $line->product?->product_name,
                'image' => $line->product_image,
                'quantity' => (float) $line->quantity,
                'unit' => $line->product_unit ?: 'piece',
                'unit_price' => (float) $line->unit_price,
                'subtotal' => (float) $line->line_total,
            ]),
            'history' => $history,
            'timeline' => $timeline,
        ];
    }
}
