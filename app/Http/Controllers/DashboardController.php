<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $admin = $request->user()->role === 'admin';
        $sales = Transaction::query()->when(! $admin, fn ($query) => $query->where('user_id', $request->user()->id));
        $today = now()->startOfDay();
        $start = $today->copy()->subDays(6);
        $daily = (clone $sales)->whereBetween('created_at', [$start, $today->copy()->endOfDay()])
            ->selectRaw('DATE(created_at) AS day, SUM(total) AS revenue')->groupByRaw('DATE(created_at)')->pluck('revenue', 'day');
        $labels = [];
        $values = [];
        for ($day = $start->copy(); $day <= $today; $day->addDay()) {
            $labels[] = $day->format('d/m');
            $values[] = (int) ($daily[$day->toDateString()] ?? 0);
        }
        $todaySales = (clone $sales)->whereBetween('created_at', [$today, $today->copy()->endOfDay()]);

        $yesterday = $today->copy()->subDay();
        $best = TransactionDetail::query()
            ->join('products', 'products.id', '=', 'transaction_details.product_id')
            ->whereIn('transaction_id', (clone $sales)->select('id'))
            ->selectRaw('products.name, SUM(qty) AS units')
            ->groupBy('products.id', 'products.name')->orderByDesc('units')->orderBy('products.name')->limit(5)->get();

        return view('dashboard', [
            'produkMenipis' => Product::where('stock', '<', config('pos.low_stock', 10))->count(),
            'yesterdayRevenue' => (clone $sales)->whereBetween('created_at', [$yesterday, $yesterday->copy()->endOfDay()])->sum('total'),
            'best' => $best,
            'labels' => $labels, 'values' => $values, 'revenue' => (clone $todaySales)->sum('total'),
            'count' => $todaySales->count(), 'latest' => $sales->with('user')->latest('id')->limit(5)->get(),
            'low' => $admin ? Product::where('stock', '<=', config('pos.low_stock'))->orderBy('stock')->orderBy('name')->limit(8)->get() : null,
        ]);
    }
}
