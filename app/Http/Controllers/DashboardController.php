<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Account;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the main dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Get dashboard stats based on user role
        $stats = $this->getDashboardStats($user);
        
        return Inertia::render('dashboard', [
            'stats' => $stats,
            'user' => $user,
        ]);
    }

    /**
     * Get dashboard statistics based on user role.
     *
     * @param  \App\Models\User  $user
     * @return array
     */
    protected function getDashboardStats($user)
    {
        $stats = [];

        if ($user->isAdmin()) {
            // Admin gets full access to all stats
            $stats = [
                'total_customers' => Customer::count(),
                'total_sales' => Sale::completed()->count(),
                'total_revenue' => Sale::completed()->sum('total_amount'),
                'low_stock_items' => InventoryItem::lowStock()->count(),
                'raw_materials' => InventoryItem::rawMaterials()->count(),
                'finished_products' => InventoryItem::finishedProducts()->count(),
                'recent_sales' => Sale::with(['customer', 'user'])
                    ->latest()
                    ->take(5)
                    ->get(),
                'top_products' => DB::table('sale_items')
                    ->join('inventory_items', 'sale_items.inventory_item_id', '=', 'inventory_items.id')
                    ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
                    ->where('sales.status', 'completed')
                    ->select('inventory_items.name', DB::raw('SUM(sale_items.quantity) as total_sold'))
                    ->groupBy('inventory_items.id', 'inventory_items.name')
                    ->orderBy('total_sold', 'desc')
                    ->take(5)
                    ->get(),
            ];
        } elseif ($user->isSalesStaff()) {
            // Sales staff gets sales and customer data
            $stats = [
                'total_customers' => Customer::count(),
                'my_sales' => Sale::where('user_id', $user->id)->completed()->count(),
                'my_revenue' => Sale::where('user_id', $user->id)->completed()->sum('total_amount'),
                'recent_sales' => Sale::with(['customer'])
                    ->where('user_id', $user->id)
                    ->latest()
                    ->take(5)
                    ->get(),
            ];
        } elseif ($user->isWarehouseStaff()) {
            // Warehouse staff gets inventory data
            $stats = [
                'total_inventory' => InventoryItem::count(),
                'low_stock_items' => InventoryItem::lowStock()->count(),
                'raw_materials' => InventoryItem::rawMaterials()->count(),
                'finished_products' => InventoryItem::finishedProducts()->count(),
                'low_stock_details' => InventoryItem::lowStock()
                    ->select('name', 'quantity', 'min_reorder_quantity')
                    ->take(10)
                    ->get(),
            ];
        }

        return $stats;
    }
}