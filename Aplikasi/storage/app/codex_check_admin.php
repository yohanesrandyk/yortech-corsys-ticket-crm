<?php
require 'Aplikasi/vendor/autoload.php';
$app = require 'Aplikasi/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$roles = App\Models\Role::query()->select('id','code','name')->orderBy('id')->get()->toArray();
$adminCount = App\Models\User::query()->whereHas('roles', fn($q) => $q->where('code', 'A'))->count();
var_export(['roles' => $roles, 'admin_count' => $adminCount]);
