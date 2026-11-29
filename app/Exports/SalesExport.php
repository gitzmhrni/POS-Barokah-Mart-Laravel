<?php

namespace App\Exports;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class SalesExport implements Export, WithMultipleSheets
{
    public function __construct(private array $filters) {}

    public static function salesQuery(array $filters)
    {
        return Transaction::whereBetween('created_at', [
            Carbon::parse($filters['start'])->startOfDay(),
            Carbon::parse($filters['end'])->endOfDay(),
        ])->when($filters['user_id'] ?? null, fn ($query, $id) => $query->where('user_id', $id));
    }

    public function sheets(): array
    {
        $sales = self::salesQuery($this->filters);

        return [
            new SalesSheet((clone $sales)->with('user')->orderBy('id'), 'Penjualan',
                ['Invoice', 'Tanggal', 'Kasir', 'Total (Rp)', 'Bayar (Rp)', 'Kembali (Rp)'],
                fn ($row) => [$row->invoice_number, $row->created_at->format('d/m/Y H:i'), $row->user->name, (int) $row->total, (int) $row->pay, (int) $row->change]),
            new SalesSheet(
                TransactionDetail::query()->join('products', 'products.id', '=', 'transaction_details.product_id')
                    ->whereIn('transaction_id', $sales->select('id'))
                    ->selectRaw('products.code, products.name, SUM(qty) AS units, SUM(subtotal) AS revenue')
                    ->groupBy('products.id', 'products.code', 'products.name')->orderByDesc('units')->orderBy('products.code'),
                'Produk Terlaris', ['Kode', 'Produk', 'Unit', 'Omzet (Rp)'],
                fn ($row) => [$row->code, $row->name, (int) $row->units, (int) $row->revenue]),
        ];
    }
}

class SalesSheet extends DefaultValueBinder implements FromQuery, WithCustomValueBinder, WithHeadings, WithMapping, WithTitle
{
    public function __construct(
        private Builder $builder,
        private string $name,
        private array $columns,
        private \Closure $mapper,
    ) {}

    public function query(): Builder
    {
        return $this->builder;
    }

    public function headings(): array
    {
        return $this->columns;
    }

    public function map($row): array
    {
        return ($this->mapper)($row);
    }

    public function title(): string
    {
        return $this->name;
    }

    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }
}
