<?php

namespace App\Http\Controllers;

use App\Models\SalesInvoice;
use App\Models\SalesInvoiceLine;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerPayment;
use App\Models\SalesInvoiceStatusHistory;
use App\Services\OrderStockService;

class SalesInvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $invoices = SalesInvoice::with(['customer', 'farm'])
            ->where('order_status', '!=', 'Cancelled')
            ->latest('invoice_date')->paginate(15);
        return view('sales_invoices.index', compact('invoices'));
    }

    public function create()
    {
        $farms     = Farm::where('status', 'active')->get();
        $customers = Customer::where('status', 'active')->get();
        $products  = Product::where('status', 'active')->get();

        $lastInvoice = SalesInvoice::orderBy('id', 'desc')->first();
        $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(($lastInvoice ? $lastInvoice->id + 1 : 1), 4, '0', STR_PAD_LEFT);

        return view('sales_invoices.create', compact('farms', 'customers', 'products', 'invoiceNumber'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'farm_id'          => 'required|exists:farms,id',
            'customer_id'      => 'required|exists:customers,id',
            'invoice_number'   => 'required|string|max:50|unique:sales_invoices,invoice_number',
            'invoice_date'     => 'required|date',
            'due_date'         => 'nullable|date|after_or_equal:invoice_date',
            'tax_amount'       => 'nullable|numeric|min:0',
            'discount_amount'  => 'nullable|numeric|min:0',
            'paid_amount'      => 'nullable|numeric|min:0',
            'notes'            => 'nullable|string',
            'items'            => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'payment_method'    => 'nullable|string|max:30',
            'payment_reference' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($data) {
            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $subtotal += $item['quantity'] * $item['unit_price'];
            }

            $tax      = $data['tax_amount'] ?? 0;
            $discount = $data['discount_amount'] ?? 0;
            $total    = $subtotal + $tax - $discount;
            $paid     = $data['paid_amount'] ?? 0;
            $due      = $total - $paid;

            $status = 'unpaid';
            if ($paid >= $total) $status = 'paid';
            elseif ($paid > 0)   $status = 'partial';

            $invoice = SalesInvoice::create([
                'farm_id'         => $data['farm_id'],
                'customer_id'     => $data['customer_id'],
                'invoice_number'  => $data['invoice_number'],
                'invoice_date'    => $data['invoice_date'],
                'due_date'        => $data['due_date'] ?? null,
                'subtotal'        => $subtotal,
                'tax_amount'      => $tax,
                'discount_amount' => $discount,
                'total_amount'    => $total,
                'paid_amount'     => $paid,
                'due_amount'      => $due,
                'status'          => $status,
                'notes'           => $data['notes'] ?? null,
                'created_by'      => Auth::id(),
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                SalesInvoiceLine::create([
                    'sales_invoice_id' => $invoice->id,
                    'product_id'       => $product->id,
                    'quantity'         => $item['quantity'],
                    'unit_price'       => $item['unit_price'],
                    'line_total'       => $item['quantity'] * $item['unit_price'],
                    'cost_price'       => $product->cost_price,
                ]);
            }

            // 👇 Payment record তৈরি (যদি paid > 0)
            if ($paid > 0) {
                $lastPay = CustomerPayment::orderBy('id', 'desc')->first();
                $payNum = 'PAY-' . date('Ymd') . '-' . str_pad(($lastPay ? $lastPay->id + 1 : 1), 4, '0', STR_PAD_LEFT);

                CustomerPayment::create([
                    'customer_id'      => $data['customer_id'],
                    'sales_invoice_id' => $invoice->id,
                    'payment_number'   => $payNum,
                    'payment_date'     => $data['invoice_date'],
                    'amount'           => $paid,
                    'payment_method'   => $data['payment_method'] ?? 'cash',
                    'reference_no'     => $data['payment_reference'] ?? null,
                    'notes'            => 'Auto from Invoice ' . $invoice->invoice_number,
                ]);
            }

            // Customer balance আপডেট
            $customer = Customer::find($data['customer_id']);
            if ($customer && $due > 0) {
                $customer->current_balance += $due;
                $customer->save();
            }
        });

        return redirect()->route('sales-invoices.index')
            ->with('success', 'Invoice created successfully!');
    }

    public function show(SalesInvoice $salesInvoice)
    {
        $salesInvoice->load(['customer', 'farm', 'lines.product', 'createdBy', 'payments', 'statusHistory.createdBy']);
        return view('sales_invoices.show', compact('salesInvoice'));
    }

    public function updateOrderStatus(Request $request, SalesInvoice $salesInvoice)
    {
        $data = $request->validate([
            'order_status' => 'required|string|in:Order Placed,Order Confirmed,Processing,Packed,Shipped,Out for Delivery,Delivered,Cancelled',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($salesInvoice, $data) {
            $salesInvoice = SalesInvoice::lockForUpdate()->findOrFail($salesInvoice->id);
            $oldStatus = $salesInvoice->order_status;
            $stockService = app(OrderStockService::class);
            if ($data['order_status'] === 'Cancelled' && $oldStatus !== 'Cancelled') {
                $stockService->restoreInvoice($salesInvoice);
                $salesInvoice->customer?->decrement('current_balance', (float) $salesInvoice->due_amount);
            } elseif ($oldStatus === 'Cancelled' && $data['order_status'] !== 'Cancelled') {
                $stockService->deductInvoice($salesInvoice);
                $salesInvoice->customer?->increment('current_balance', (float) $salesInvoice->due_amount);
            }
            $salesInvoice->update(['order_status' => $data['order_status']]);
            SalesInvoiceStatusHistory::create([
                'sales_invoice_id' => $salesInvoice->id,
                'status' => $data['order_status'],
                'notes' => $data['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);
        });

        return back()->with('success', 'Order status updated successfully!');
    }

    public function recordPayment(Request $request, SalesInvoice $salesInvoice)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|max:30',
            'reference_no' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($salesInvoice, $data) {
            $salesInvoice = SalesInvoice::lockForUpdate()->findOrFail($salesInvoice->id);
            $amount = round((float) $data['amount'], 2);
            $due = round((float) $salesInvoice->due_amount, 2);

            if ($amount > $due) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'Payment amount cannot exceed the outstanding due.',
                ]);
            }

            $lastPayment = CustomerPayment::lockForUpdate()->latest('id')->first();
            $paymentNumber = 'PAY-' . date('Ymd') . '-' . str_pad(
                ($lastPayment ? $lastPayment->id + 1 : 1),
                4,
                '0',
                STR_PAD_LEFT
            );

            CustomerPayment::create([
                'customer_id' => $salesInvoice->customer_id,
                'sales_invoice_id' => $salesInvoice->id,
                'payment_number' => $paymentNumber,
                'payment_date' => now()->toDateString(),
                'amount' => $amount,
                'payment_method' => $data['payment_method'],
                'reference_no' => $data['reference_no'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $paid = round((float) $salesInvoice->paid_amount + $amount, 2);
            $remaining = round(max(0, (float) $salesInvoice->total_amount - $paid), 2);
            $status = $remaining <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');

            $salesInvoice->update([
                'paid_amount' => $paid,
                'due_amount' => $remaining,
                'status' => $status,
            ]);

            $customer = Customer::lockForUpdate()->findOrFail($salesInvoice->customer_id);
            $customer->decrement('current_balance', $amount);
        });

        return back()->with('success', 'Payment recorded successfully!');
    }

    public function destroy(SalesInvoice $salesInvoice)
    {
        if ($salesInvoice->paid_amount > 0) {
            return back()->withErrors(['error' => 'Cannot delete an invoice with payments.']);
        }

        DB::transaction(function () use ($salesInvoice) {
            $customer = $salesInvoice->customer;
            if ($customer) {
                $customer->current_balance -= $salesInvoice->due_amount;
                $customer->save();
            }
            $salesInvoice->delete();
        });

        return redirect()->route('sales-invoices.index')
            ->with('success', 'Invoice deleted successfully!');
    }
}