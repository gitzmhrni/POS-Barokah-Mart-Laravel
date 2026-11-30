<?php

namespace App\Http\Controllers;

use App\Exports\SalesExport;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    private function filters(Request $request): array
    {
        $today = now();
        $request->mergeIfMissing(['start' => $today->copy()->subDays(6)->toDateString(), 'end' => $today->toDateString()]);

        return $request->validate([
            'start' => 'required|date_format:Y-m-d',
            'end' => 'required|date_format:Y-m-d|after_or_equal:start',
            'user_id' => 'nullable|integer|exists:users,id',
        ]);
    }

    public function sales(Request $request)
    {
        $filters = $this->filters($request);
        $query = SalesExport::salesQuery($filters);

        return view('reports.sales', [
            'filters' => $filters, 'revenue' => (clone $query)->sum('total'),
            'sales' => $query->with('user')->latest('id')->paginate(20)->withQueryString(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function export(Request $request)
    {
        $filters = $this->filters($request);

        return Excel::download(new SalesExport($filters), "laporan-penjualan-{$filters['start']}-{$filters['end']}.xlsx");
    }
}
