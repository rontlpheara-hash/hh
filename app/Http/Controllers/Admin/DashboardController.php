<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'categoryCount' => Category::count(),
            'productCount' => Product::count(),
            'lowStockCount' => Product::whereColumn('quantity', '<=', 'reorder_level')->count(),
            'todaySalesCount' => Sale::whereDate('sold_at', today())->count(),
            'todaySalesTotal' => Sale::whereDate('sold_at', today())->sum('total_usd'),
            'todayPurchaseTotal' => Purchase::whereDate('purchased_at', today())->sum('total_usd'),
            'inventoryValue' => Product::query()->sum(DB::raw('quantity * cost_price_usd')),
            'recentSales' => Sale::with(['customer', 'cashier'])->latest('sold_at')->limit(6)->get(),
            'lowStockProducts' => Product::with('category')
                ->whereColumn('quantity', '<=', 'reorder_level')
                ->orderBy('quantity')
                ->limit(8)
                ->get(),
        ]);
    }
}
