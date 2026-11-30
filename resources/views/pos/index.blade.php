<x-app-layout>

    <x-slot:header>Transaksi Penjualan</x-slot:header>

    @php
        $previous = collect(old('items', []))
            ->filter(fn ($item) =>
                is_array($item) &&
                isset($item['product_id'], $item['qty'])
            );

        $previousProducts = \App\Models\Product::whereKey(
            $previous->pluck('product_id')
                ->filter(fn ($id) => is_numeric($id))
                ->all()
        )->get()->keyBy('id');

        $cart = $previous->map(function ($item) use ($previousProducts) {
            if (!is_numeric($item['product_id']) || !is_numeric($item['qty'])) {
                return null;
            }

            $p = $previousProducts->get($item['product_id']);

            return $p ? [
                'product_id' => $p->id,
                'name' => $p->name,
                'price' => (int) $p->price,
                'stock' => $p->stock,
                'qty' => (int) $item['qty']
            ] : null;

        })->filter()->values();
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start"
         x-data="cart(
            @js($cart),
            @js(old('pay', 0)),
            @js('pos-cart-'.auth()->id()),
            @js(session()->hasOldInput())
         )">

        {{-- KOLOM KIRI: DAFTAR PRODUK --}}

        <div class="lg:col-span-2">

            <x-card>

                <input type="text"
                       x-model="keyword"
                       placeholder="Cari nama atau kode produk..."
                       class="w-full mb-4"
                       autocomplete="off">

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 max-h-[420px] overflow-y-auto pr-2">

                    @forelse($products as $product)

                        @php
                            $item = [
                                'product_id' => $product->id,
                                'name' => $product->name,
                                'price' => (int) $product->price,
                                'stock' => $product->stock
                            ];
                        @endphp

                        <button type="button"

                                data-search="{{ $product->name }} {{ $product->code }}"

                                x-show="$el.dataset.search.toLowerCase().includes(keyword.trim().toLowerCase())"

                                @click="add(@js($item))"

                                class="cursor-pointer border border-gray-400 rounded-md p-3 text-left hover:bg-indigo-50 hover:border-indigo-600">

                            <p class="text-sm font-medium">
                                {{ $product->name }}
                            </p>

                            <p class="text-xs text-gray-500">
                                Stok: {{ $product->stock }}
                            </p>

                            <p class="text-sm font-semibold text-indigo-600">
                                {{ $product->formatted_price }}
                            </p>

                        </button>

                    @empty

                        <p class="text-sm text-gray-500">
                            Belum ada produk tersedia.
                        </p>

                    @endforelse

                </div>

            </x-card>

        </div>

        {{-- KOLOM KANAN: KERANJANG --}}

        <div>

            <x-card>

                <h3 class="font-semibold mb-3">
                    Keranjang
                </h3>

                <form action="{{ route('pos.store') }}"
                      method="POST">

                    @csrf

                    <template x-for="(item, index) in items"
                              :key="item.product_id">

                        <div class="flex items-center gap-3 border-b border-gray-200 py-3">

                            <div class="flex-1 min-w-0">

                                <p class="text-sm font-medium"
                                   x-text="item.name">
                                </p>

                                <p class="text-xs text-gray-500"
                                   x-text="rupiah(item.price)">
                                </p>

                            </div>

                            <input type="number"
                                   min="1"
                                   :max="Math.min(item.stock, 10000)"
                                   x-model.number="item.qty"
                                   class="w-16 text-center"
                                   required>

                            <button type="button"
                                    @click="items.splice(index, 1)"
                                    class="text-red-500 cursor-pointer">
                                &times;
                            </button>

                            <input type="hidden"
                                   :name="'items[' + index + '][product_id]'"
                                   :value="item.product_id">

                            <input type="hidden"
                                   :name="'items[' + index + '][qty]'"
                                   :value="item.qty">

                        </div>

                    </template>

                    <div class="border-t border-gray-400 pt-3 mt-3 space-y-3">

                        <div class="flex justify-between font-semibold">

                            <span>Total</span>

                            <span x-text="rupiah(total)">Rp0</span>

                        </div>

                        <label>Bayar

                            <input type="number"
                                   name="pay"
                                   min="1"
                                   x-model.number="pay"
                                   required>

                        </label>

                        <div class="flex justify-between text-sm">

                            <span>Kembalian</span>

                            <span x-text="rupiah(Math.max(0, Number(pay) - total))">
                                Rp0
                            </span>

                        </div>

                        <button type="submit"
                                disabled
                                :disabled="!items.length || Number(pay) < total"
                                class="w-full bg-indigo-600 text-white py-2 rounded-md cursor-pointer hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed">

                            Simpan Transaksi

                        </button>

                    </div>

                </form>

            </x-card>

        </div>

    </div>

</x-app-layout>