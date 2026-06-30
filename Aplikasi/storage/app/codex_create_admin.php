<?php
require 'Aplikasi/vendor/autoload.php';
$app = require 'Aplikasi/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

$email = 'admin@corsys.local';
$password = 'Admin1234!';

$user = User::where('email', $email)->first();
if (! $user) {
    $latest = User::query()
        ->where('code', 'like', 'U%')
        ->select('code')
        ->orderByRaw('CAST(SUBSTRING(code, 2) AS UNSIGNED) DESC')
        ->value('code');
    $nextNumber = $latest ? ((int) substr($latest, 1)) + 1 : 1;
    $nextCode = 'U' . str_pad((string) $nextNumber, 8, '0', STR_PAD_LEFT);

    $user = new User();
    $user->userid = $nextCode;
    $user->nama = 'Administrator';
    $user->email = $email;
    $user->nohp = '081234567890';
    $user->password = Hash::make($password);
    $user->clientid = null;
    $user->avatar = '';
    $user->remember_token = Str::random(32);
    $user->created_at = now();
    $user->updated_at = now();
    $user->save();
}

$user->syncAuthorization(User::ROLE_ADMIN);

var_export([
    'id' => $user->id,
    'code' => $user->userid,
    'name' => $user->nama,
    'email' => $user->email,
    'role' => $user->primaryRoleCode(),
]);
