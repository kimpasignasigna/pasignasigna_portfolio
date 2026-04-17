<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Biodata;

$biodata = Biodata::first();
if ($biodata) {
    $biodata->profile_image = 'profile/FgOQ7fMM8ovS1utYElopjrCGhSM3THi6zduLzdzu.jpg';
    $biodata->save();
    echo "Profile picture updated successfully!\n";
} else {
    echo "Biodata not found!\n";
}
