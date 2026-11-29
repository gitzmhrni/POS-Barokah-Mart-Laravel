<x-app-layout>
    <x-slot:header>{{ $order->exists ? 'Ubah pembelian' : 'Catat pembelian' }}</x-slot:header>
    <x-card>
        @if($suppliers->isEmpty() || ($products->isEmpty() && !$order->exists))
            <p>Tambahkan <a class="link" href="{{ route('suppliers.create') }}">supplier</a> dan <a class="link" href="{{ route('products.create') }}">produk aktif</a> terlebih dahulu.</p>
        @else
            @php($lines = $order->details->map->only(['product_id', 'qty', 'cost']))
            @php($options = $products->concat($order->details->pluck('product'))->unique('id'))
            <form method="POST" action="{{ $order->exists ? route('purchase-orders.update', $order) : route('purchase-orders.store') }}"
                  x-data="purchase(@js(array_values((array) old('items', $lines->all()))))" class="grid gap-4">
                @csrf
                @if($order->exists) @method('PUT') @endif
                <div class="grid gap-4 sm:grid-cols-2">
                    <label>Supplier<select name="supplier_id" required><option value="">Pilih supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id', $order->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                        @endforeach
                    </select></label>
                    <label>Tanggal penerimaan<input type="date" name="ordered_on" max="{{ now()->toDateString() }}" value="{{ old('ordered_on', $order->ordered_on) }}" required></label>
                </div>
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid items-end gap-2 border-b border-stone-200 pb-3 sm:grid-cols-[2fr_1fr_1fr_auto]">
                        <label>Produk<select :name="`items[${index}][product_id]`" x-model="item.product_id" required><option value="">Pilih produk</option>
                            @foreach($options as $product)<option value="{{ $product->id }}">{{ $product->code }} · {{ $product->name }}{{ $product->trashed() ? ' (arsip)' : '' }}</option>@endforeach
                        </select></label>
                        <label>Jumlah<input type="number" min="1" max="10000" :name="`items[${index}][qty]`" x-model.number="item.qty" required></label>
                        <label>Biaya per unit (Rp)<input type="number" min="1" max="1000000000" :name="`items[${index}][cost]`" x-model.number="item.cost" required></label>
                        <button type="button" class="danger px-2 py-2" @click="items.splice(index, 1)" x-show="items.length > 1">Hapus baris</button>
                    </div>
                </template>
                <div class="flex flex-wrap gap-3">
                    <button type="button" class="btn-muted cursor-pointer" @click="add()" :disabled="items.length >= 50">Tambah baris</button>
                    <button class="btn" type="submit">Simpan dan sesuaikan stok</button>
                    <a class="btn-muted" href="{{ route('purchase-orders.index') }}">Batal</a>
                </div>
            </form>
        @endif
    </x-card>
</x-app-layout>
