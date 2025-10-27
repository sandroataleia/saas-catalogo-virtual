<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Api\Category;
use App\Models\Api\Product;
use App\Models\User;
use App\Models\Api\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Para transação, se necessário

class DashboardController extends Controller
{
    /**
     * Retorna as estatísticas para o dashboard do admin.
     */
    public function index(Request $request)
    {
        // Usar DB::transaction para garantir consistência 
        // é uma boa prática, embora aqui sejam apenas contagens.
        $stats = DB::transaction(function () {
            // Contar vendas (orders)
            $totalSales = Order::count();
            $totalRevenue = (float) Order::sum('total_amount');
            
            // Vendas do mês atual
            $monthlySales = Order::whereMonth('created_at', now()->month)
                                 ->whereYear('created_at', now()->year)
                                 ->count();
            
            $monthlyRevenue = (float) Order::whereMonth('created_at', now()->month)
                                   ->whereYear('created_at', now()->year)
                                   ->sum('total_amount');

            return [
                'products' => Product::count(),
                'categories' => Category::count(),
                'users' => User::count(),
                'total_sales' => $totalSales,
                'total_revenue' => $totalRevenue,
                'monthly_sales' => $monthlySales,
                'monthly_revenue' => $monthlyRevenue,
            ];
        });

    // Buscar os 5 produtos mais recentes
    $recentProducts = Product::with('category')
                ->latest() // Ordena por created_at DESC
                ->take(5)
                ->get();

        // Buscar as 5 vendas mais recentes
        $recentOrders = Order::with('user')
                            ->latest()
                            ->take(5)
                            ->get()
                            ->map(function ($order) {
                                return [
                                    'id' => $order->id,
                                    'user_name' => $order->user->name ?? 'N/A',
                                    'total_amount' => (float) $order->total_amount,
                                    'status' => $order->status,
                                    'created_at' => $order->created_at->toIso8601String(),
                                ];
                            });

        return response()->json([
            'stats' => $stats,
            'recent_products' => [ 'data' => $recentProducts ],
            'recent_orders' => $recentOrders,
        ]);
    }
}