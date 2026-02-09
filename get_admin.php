<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$admin = App\Models\Admin::first();

if ($admin) {
    echo 'Admin Email: ' . $admin->email . ', Password: password' . PHP_EOL;
} else {
    echo 'No admin found.' . PHP_EOL;
}
