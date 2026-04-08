<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test session flash
session()->flash('test_success', 'This is a test message');
echo "Session flash set. Check if it appears on order history page.\n";
echo "Test URL: http://localhost/raskha-main/public/riwayat-pesanan\n";
</content>
<parameter name="filePath">c:\xampp\htdocs\raskha-main\raskha-main\test_session.php