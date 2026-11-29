<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        foreach (['admin' => 'Admin Toko', 'kasir' => 'Kasir Toko'] as $role => $name) {
            $user = User::firstOrNew(['email' => $role.'@barokahmart.test']);
            if (! $user->exists) {
                $user->forceFill(['role' => $role, 'name' => $name, 'password' => Hash::make('password')])->save();
            }
        }

        $category = Category::where('name', 'Sembako')->firstOrFail();
        foreach ([['MG-001', 'Minyak Goreng 1L', 18000, 40], ['BR-001', 'Beras 5 kg', 73000, 8], ['GL-001', 'Gula 1 kg', 17000, 1]] as [$code, $name, $price, $stock]) {
            Product::withTrashed()->firstOrCreate(compact('code'), [
                'category_id' => $category->id, 'name' => $name, 'price' => $price, 'stock' => $stock,
            ]);
        }
    }
}
