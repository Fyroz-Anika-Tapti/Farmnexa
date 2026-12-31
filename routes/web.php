<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\CostCentreController;
use App\Http\Controllers\PoultryBatchController;
use App\Http\Controllers\AnimalSaleController;
use App\Http\Controllers\MilkProductionController;
use App\Http\Controllers\EggProductionController;
use App\Http\Controllers\MilkProcessingController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesInvoiceController;
use App\Http\Controllers\AnimalFeedController;
use App\Http\Controllers\AnimalExpenseController;
use App\Http\Controllers\PoultryPriceController;
use App\Http\Controllers\PoultrySaleController;
use App\Http\Controllers\EggPriceController;
use App\Http\Controllers\EggSaleController;
use App\Http\Controllers\ShedLeaseAgreementController;
use App\Http\Controllers\ShedLeaseAnimalController;
use App\Http\Controllers\ShedLeaseExpenseController;
use App\Http\Controllers\ShedLeaseSaleController;

Route::get('/', function () {
    return view('layouts.welcome');
});


Auth::routes();


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::get('/test-permission', function () {
    $user = auth()->user();

    if (!$user) {
        return 'first login to view this page: <a href="/login">Login</a>';
    }

    return response()->json([
        'user'           => $user->email,
        'roles'          => $user->getRoleNames(),
        'all_permissions'=> $user->getAllPermissions()->pluck('name'),
        'can_farm_view'  => $user->can('farm.view'),
        'can_farm_edit'  => $user->can('farm.edit'),
        'can_animal_view'=> $user->can('animal.view'),
        'can_role_delete'=> $user->can('role.delete'),
    ]);
})->middleware('auth');



Route::middleware(['auth', 'permission:farm.view'])->get('/farms-test', function () {
    return '✅ you have the farm.view permission — welcome!';
});



Route::middleware(['auth', 'role:Owner'])->get('/owner-test', function () {
    return '👑 you are the Owner — this page is for Owners only!';
});



Route::middleware(['auth', 'permission:farm.create|farm.edit'])->get('/farms-manage', function () {
    return '✅ you have either the farm.create or farm.edit permission — welcome!';
});

Route::middleware(['auth'])->group(function () {
    Route::resource('farms', FarmController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::resource('farms', FarmController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::resource('farms', FarmController::class);
    Route::resource('sections', SectionController::class)->except(['show']);

    Route::resource('animals', AnimalController::class)->except(['show']); 
    // Bulk Feed
Route::get('animals/bulk-feed', [AnimalFeedController::class, 'bulkCreate'])->name('animals.feeds.bulk');
Route::post('animals/bulk-feed', [AnimalFeedController::class, 'bulkStore'])->name('animals.feeds.bulk.store');
    // Animal Show (Cost Summary)
Route::get('animals/{animal}', [AnimalController::class, 'show'])->name('animals.show');

// Animal Feed Records
Route::get('animals/{animal}/feeds', [AnimalFeedController::class, 'index'])->name('animals.feeds.index');
Route::get('animals/{animal}/feeds/create', [AnimalFeedController::class, 'create'])->name('animals.feeds.create');
Route::post('animals/{animal}/feeds', [AnimalFeedController::class, 'store'])->name('animals.feeds.store');
Route::delete('feeds/{record}', [AnimalFeedController::class, 'destroy'])->name('animals.feeds.destroy');

// Animal Expense Page (Dynamic)
Route::get('animal-expenses', [AnimalExpenseController::class, 'page'])->name('animal-expenses.page');
Route::get('animal-expenses/{animal}/info', [AnimalExpenseController::class, 'getAnimalInfo'])->name('animal-expenses.info');
Route::post('animal-expenses/{animal}', [AnimalExpenseController::class, 'storeAjax'])->name('animal-expenses.store.ajax');

// Animal Expenses
Route::get('animals/{animal}/expenses', [AnimalExpenseController::class, 'index'])->name('animals.expenses.index');
Route::get('animals/{animal}/expenses/create', [AnimalExpenseController::class, 'create'])->name('animals.expenses.create');
Route::post('animals/{animal}/expenses', [AnimalExpenseController::class, 'store'])->name('animals.expenses.store');
Route::delete('expenses/{expense}', [AnimalExpenseController::class, 'destroy'])->name('animals.expenses.destroy');
     //  Animal Weight Event 
    Route::get('animals/{animal}/weights', [App\Http\Controllers\AnimalWeightController::class, 'index'])->name('animals.weights.index');
    Route::get('animals/{animal}/weights/create', [App\Http\Controllers\AnimalWeightController::class, 'create'])->name('animals.weights.create');
    Route::post('animals/{animal}/weights', [App\Http\Controllers\AnimalWeightController::class, 'store'])->name('animals.weights.store');
    Route::delete('weights/{weight}', [App\Http\Controllers\AnimalWeightController::class, 'destroy'])->name('animals.weights.destroy');  

    //  Animal Health Event 
Route::get('animals/{animal}/health', [App\Http\Controllers\AnimalHealthController::class, 'index'])->name('animals.health.index');
Route::get('animals/{animal}/health/create', [App\Http\Controllers\AnimalHealthController::class, 'create'])->name('animals.health.create');
Route::post('animals/{animal}/health', [App\Http\Controllers\AnimalHealthController::class, 'store'])->name('animals.health.store');
Route::delete('health/{event}', [App\Http\Controllers\AnimalHealthController::class, 'destroy'])->name('animals.health.destroy');

// Carrying value API
Route::get('animal-sales/carrying-value/{animal}', [AnimalSaleController::class, 'getCarryingValue'])->name('animal-sales.carrying-value');

// Invoice
Route::get('animal-sales/{animalSale}/invoice', [AnimalSaleController::class, 'invoice'])->name('animal-sales.invoice');

Route::resource('animal-sales', AnimalSaleController::class)->except(['edit', 'update']);


    Route::resource('cost-centres', CostCentreController::class);

// Expense routes
Route::post('cost-centres/{costCentre}/expense', [CostCentreController::class, 'storeExpense'])->name('cost-centres.expense.store');
Route::delete('cost-centre-expenses/{expense}', [CostCentreController::class, 'destroyExpense'])->name('cost-centres.expense.destroy');


    Route::resource('poultry-batches', PoultryBatchController::class)->except(['show']);
    //  Poultry Daily Activities Nested)
Route::get('poultry-batches/{batch}/daily', [App\Http\Controllers\PoultryDailyActivityController::class, 'index'])->name('poultry-batches.daily.index');
Route::get('poultry-batches/{batch}/daily/create', [App\Http\Controllers\PoultryDailyActivityController::class, 'create'])->name('poultry-batches.daily.create');
Route::post('poultry-batches/{batch}/daily', [App\Http\Controllers\PoultryDailyActivityController::class, 'store'])->name('poultry-batches.daily.store');
Route::delete('poultry-daily/{activity}', [App\Http\Controllers\PoultryDailyActivityController::class, 'destroy'])->name('poultry-batches.daily.destroy');

// Poultry Prices
Route::get('poultry-prices', [PoultryPriceController::class, 'index'])->name('poultry-prices.index');
Route::post('poultry-prices', [PoultryPriceController::class, 'store'])->name('poultry-prices.store');
Route::delete('poultry-prices/{poultryPrice}', [PoultryPriceController::class, 'destroy'])->name('poultry-prices.destroy');

// Poultry Sales
Route::get('poultry-sales', [PoultrySaleController::class, 'index'])->name('poultry-sales.index');
Route::get('poultry-sales/create', [PoultrySaleController::class, 'create'])->name('poultry-sales.create');
Route::post('poultry-sales', [PoultrySaleController::class, 'store'])->name('poultry-sales.store');
Route::get('poultry-sales/{poultrySale}/invoice', [PoultrySaleController::class, 'invoice'])->name('poultry-sales.invoice');
Route::get('poultry-sales/{poultrySale}', [PoultrySaleController::class, 'show'])->name('poultry-sales.show');
Route::delete('poultry-sales/{poultrySale}', [PoultrySaleController::class, 'destroy'])->name('poultry-sales.destroy');
Route::post('poultry-sales/{poultrySale}/payment', [PoultrySaleController::class, 'addPayment'])->name('poultry-sales.payment');

Route::resource('milk-productions', MilkProductionController::class)->except(['show', 'edit', 'update']);
Route::resource('milk-processings', MilkProcessingController::class)->except(['show', 'edit', 'update']);

Route::resource('egg-productions', EggProductionController::class)->except(['show', 'edit', 'update']);

Route::resource('inventory-items', InventoryItemController::class)->except(['show']);
Route::resource('stock-movements', StockMovementController::class)->only(['index', 'create', 'store']);
Route::resource('suppliers', SupplierController::class)->except(['show']);
Route::resource('purchase-orders', PurchaseOrderController::class);
Route::get('purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receiveForm'])->name('purchase-orders.receive');
Route::post('purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receiveStore'])->name('purchase-orders.receive.store');

Route::resource('customers', CustomerController::class)->except(['show']);
Route::resource('products', ProductController::class)->except(['show']);
Route::resource('sales-invoices', SalesInvoiceController::class)->except(['edit', 'update']);
Route::post('sales-invoices/{salesInvoice}/order-status', [SalesInvoiceController::class, 'updateOrderStatus'])->name('sales-invoices.order-status');
Route::post('sales-invoices/{salesInvoice}/payment', [SalesInvoiceController::class, 'recordPayment'])->name('sales-invoices.payment');

// Egg Prices
Route::get('egg-prices', [EggPriceController::class, 'index'])->name('egg-prices.index');
Route::post('egg-prices', [EggPriceController::class, 'store'])->name('egg-prices.store');
Route::delete('egg-prices/{eggPrice}', [EggPriceController::class, 'destroy'])->name('egg-prices.destroy');

// Egg Sales
Route::get('egg-sales', [EggSaleController::class, 'index'])->name('egg-sales.index');
Route::get('egg-sales/create', [EggSaleController::class, 'create'])->name('egg-sales.create');
Route::post('egg-sales', [EggSaleController::class, 'store'])->name('egg-sales.store');
Route::get('egg-sales/{eggSale}/invoice', [EggSaleController::class, 'invoice'])->name('egg-sales.invoice');
Route::post('egg-sales/{eggSale}/payment', [EggSaleController::class, 'addPayment'])->name('egg-sales.payment');
Route::get('egg-sales/{eggSale}', [EggSaleController::class, 'show'])->name('egg-sales.show');
Route::delete('egg-sales/{eggSale}', [EggSaleController::class, 'destroy'])->name('egg-sales.destroy');

Route::resource('fixed-assets', App\Http\Controllers\FixedAssetController::class);

// Shed Lease
Route::resource('shed-leases', ShedLeaseAgreementController::class);
Route::get('shed-leases/{shedLease}/report', [ShedLeaseAgreementController::class, 'report'])->name('shed-leases.report');

// Shed Lease Animals
Route::post('shed-leases/{shedLease}/animals', [ShedLeaseAnimalController::class, 'store'])->name('shed-leases.animals.store');
Route::delete('shed-lease-animals/{animal}', [ShedLeaseAnimalController::class, 'destroy'])->name('shed-leases.animals.destroy');

// Shed Lease Expenses
Route::post('shed-lease-animals/{animal}/expenses', [ShedLeaseExpenseController::class, 'store'])->name('shed-leases.expenses.store');
Route::delete('shed-lease-expenses/{expense}', [ShedLeaseExpenseController::class, 'destroy'])->name('shed-leases.expenses.destroy');

// Shed Lease Sales
Route::post('shed-lease-animals/{animal}/sell', [ShedLeaseSaleController::class, 'store'])->name('shed-leases.sales.store');
Route::post('shed-lease-sales/{sale}/pay', [ShedLeaseSaleController::class, 'payOwner'])->name('shed-leases.sales.pay');

});