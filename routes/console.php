<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

/*
 * The seed accounts (@snack.local) ship with a hash whose password is unknown.
 * This sets them to a known demo password so the shop can be demonstrated.
 */
Artisan::command('snack:demo-passwords {password=Snack@123}', function (string $password) {
    $n = User::where('email', 'like', '%@snack.local')->get()->each(fn (User $u) => $u->update(['password' => $password]))->count();
    $this->info("Đã đặt mật khẩu demo cho {$n} tài khoản @snack.local.");
})->purpose('Đặt mật khẩu demo cho các tài khoản mẫu @snack.local');
