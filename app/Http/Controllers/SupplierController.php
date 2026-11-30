<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index()
    {
        return view('master-data.supplier.index', ['suppliers' => Supplier::withCount('purchaseOrders')->orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return $this->edit(new Supplier);
    }

    public function edit(Supplier $supplier)
    {
        return view('master-data.form', ['record' => $supplier, 'resource' => 'suppliers', 'title' => 'Supplier']);
    }

    public function store(Request $request)
    {
        return $this->update($request, new Supplier);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $name = Rule::unique('suppliers');
        if ($supplier->exists) {
            $name->ignore($supplier);
        }

        $supplier->fill($request->validate([
            'name' => ['required', 'string', 'max:150', $name],
            'phone' => 'nullable|string|max:40',
            'address' => 'nullable|string|max:500',
        ]))->save();

        return to_route('suppliers.index')->with('status', 'Supplier disimpan.');
    }

    public function destroy(Supplier $supplier)
    {
        try {
            $supplier->delete();
        } catch (QueryException $exception) {
            if (! $supplier->purchaseOrders()->exists()) {
                throw $exception;
            }

            return back()->withErrors(['supplier' => 'Supplier masih memiliki riwayat pembelian.']);
        }

        return back()->with('status', 'Supplier dihapus.');
    }
}
