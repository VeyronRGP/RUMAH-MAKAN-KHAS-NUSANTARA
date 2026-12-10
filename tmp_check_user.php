<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

$u = App\Models\User::where('email', 'admin@admin.com')->first();
if ($u) {
    echo "found\n";
    var_dump($u->email, $u->status, $u->password);
} else {
    echo "not-found\n";
}
