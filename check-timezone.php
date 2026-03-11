<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Timezone Check ===\n";
echo "Config Timezone: " . config('app.timezone') . "\n";
echo "Current Time: " . now()->format('Y-m-d H:i:s') . "\n";
echo "Current Timezone: " . now()->timezone->getName() . "\n\n";

$topup = App\Models\BalanceTopup::find(2);
if ($topup) {
    echo "=== Topup #2 ===\n";
    echo "Created At (database raw): " . $topup->getAttributes()['created_at'] . "\n";
    echo "Created At (Carbon formatted): " . $topup->created_at->format('d M Y H:i:s') . "\n";
    echo "Timezone: " . $topup->created_at->timezone->getName() . "\n";
} else {
    echo "Topup not found\n";
}
