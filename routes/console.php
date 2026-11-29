<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('pos:admin {email} {--name=Admin Toko}', function () {
    $data = Validator::make([
        'email' => $this->argument('email'),
        'name' => $this->option('name'),
        'password' => $this->secret('Masukkan kata sandi admin'),
    ], [
        'email' => 'required|email|max:254|unique:users,email',
        'name' => 'required|string|max:150',
        'password' => 'required|string|min:12|max:72',
    ])->validate();

    (new User($data))->forceFill(['role' => 'admin'])->save();
    $this->info('Akun admin berhasil dibuat.');
})->purpose('Membuat akun administrator POS');
