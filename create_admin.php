<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

DB::table('roles')->updateOrInsert(['id' => 1], ['name' => 'Admin']);
$user = User::updateOrCreate(
    ['email' => 'admin@admin.com'],
    [
        'name' => 'System Admin',
        'password' => Hash::make('password'),
        'role_id' => 1,
    ]
);
echo "Admin user created: admin@admin.com / password\n";
