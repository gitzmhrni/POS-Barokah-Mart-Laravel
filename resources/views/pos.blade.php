<x-app-layout>
    <x-slot:header>Kasir</x-slot:header>
    @php
        $previous = collect(old('items', []))->filter(fn ($item) => is_array($item) && isset($item['product_id'], $item['qty']));
        $previousProducts = \App\Models\Product::whereKey($previous->pluck('product_id')->filter(fn ($id) => is_numeric($id))->all())->get()->keyBy('id');
        $cart = $previous->map(function ($item) use ($previousProducts) {
            if (! is_numeric($item['product_id']) || ! is_numeric($item['qty'])) return null;
            $p = $previousProducts->get($item['product_id']);
            return $p ? ['product_id' => $p->id, 'name' => $p->name, 'price' => (int) $p->price, 'stock' => $p->stock, 'qty' => (int) $item['qty']] : null;
        })->filter()->values();
    @endphp
    <div class="grid gap-5 lg:grid-cols-[1.25fr_1fr]" x-data="cart(@js($cart), @js(old('pay', '')), @js('pos-cart-'.auth()->id()), @js(session()->hasOldInput()))">
        <x-card>
            <form method="GET" class="mb-5 flex items-end gap-2">
                <label class="grow">Cari produk<input name="q" placeholder="Nama atau kode" value="{{ request('q') }}"></label>
                <button class="btn">Cari</button><a class="btn-muted" href="{{ route('pos.index') }}">Reset</a>
            </form>
            <div class="grid gap-2 sm:grid-cols-2">
                @forelse($products as $product)
                    @php($item = ['product_id' => $product->id, 'name' => $product->name, 'price' => (int) $product->price, 'stock' => $product->stock])
                    <button type="button" class="cursor-pointer rounded-lg border border-stone-200 p-3 text-left hover:border-emerald-700 hover:bg-emerald-50" @click="add(@js($item))">
                        <span class="block font-semibold">{{ $product->name }}</span>
                        <span class="text-sm text-slate-600">{{ $product->code }} · {{ $product->formatted_price }} · Stok {{ $product->stock }}</span>
                    </button>
                @empty<p class="text-sm">Produk tersedia tidak ditemukan.</p>@endforelse
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        </x-card>
        <x-card>
            <h2 class="mb-4 text-xl font-semibold">Keranjang</h2>
            <form method="POST" action="{{ route('pos.store') }}" class="grid gap-4">
                @csrf
                <p x-cloak x-show="!items.length" class="text-sm text-slate-600">Pilih produk untuk memulai.</p>
                <template x-for="(item, index) in items" :key="index">
                    <div class="flex items-end gap-2 border-b border-stone-200 pb-3">
                        <div class="grow"><p class="font-medium" x-text="item.name"></p><p class="text-sm text-slate-600" x-text="rupiah(item.price * item.qty)"></p></div>
                        <input type="hidden" :name="`items[${index}][product_id]`" :value="item.product_id">
                        <label>Jumlah<input class="w-20" type="number" min="1" :max="Math.min(item.stock, 10000)" required x-model.number="item.qty" :name="`items[${index}][qty]`"></label>
                        <button class="danger px-1 pb-2 text-sm" type="button" @click="items.splice(index, 1)">Hapus</button>
                    </div>
                </template>
                <p class="flex justify-between text-lg font-bold"><span>Total</span><span x-text="rupiah(total)">Rp0</span></p>
                <label>Bayar (Rp)<input name="pay" type="number" min="1" required x-model.number="pay"></label>
                <p class="flex justify-between text-sm"><span>Kembalian</span><span x-text="rupiah(Math.max(0, Number(pay) - total))">Rp0</span></p>
                <button class="btn" type="submit" disabled :disabled="!items.length || Number(pay) < total">Simpan transaksi</button>
            </form>
        </x-card>
    </div>
</x-app-layout>
