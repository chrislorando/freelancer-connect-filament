<?php

use App\Models\Project;
use App\Enums\ProjectStatus;
use Illuminate\Database\Eloquent\Builder;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$userId = 1;
$builder = Project::where('assigned_to', $userId)
    ->where('status', ProjectStatus::COMPLETED);

echo "Type of builder: " . get_class($builder) . "\n";

if ($builder instanceof Builder) {
    echo "It is a Builder.\n";
} else {
    echo "It is NOT a Builder.\n";
}
