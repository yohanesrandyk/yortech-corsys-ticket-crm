<?php
require 'Aplikasi/vendor/autoload.php';
$app = require 'Aplikasi/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$user = App\Models\User::where('email', 'admin@corsys.local')->first();
var_export([
    'exists' => (bool) $user,
    'password_ok' => $user?->verifyPassword('Admin1234!'),
    'role' => $user?->primaryRoleCode(),
]);
