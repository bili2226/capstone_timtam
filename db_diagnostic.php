<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

echo "Environment: " . app()->environment() . "\n";
echo "DB Connection: " . Config::get('database.default') . "\n";
echo "DB Host: " . Config::get('database.connections.mysql.host') . "\n";
echo "DB Port: " . Config::get('database.connections.mysql.port') . "\n";
echo "DB Database: " . Config::get('database.connections.mysql.database') . "\n";
echo "DB Username: " . Config::get('database.connections.mysql.username') . "\n";

try {
    echo "\nListing tables in database '" . Config::get('database.connections.mysql.database') . "':\n";
    $tables = DB::select('SHOW TABLES');
    foreach ($tables as $table) {
        foreach ($table as $key => $value) {
            echo "- $value\n";
        }
    }
    
    echo "\nChecking 'sessions' table existence directly:\n";
    $exists = DB::getSchemaBuilder()->hasTable('sessions');
    echo "Schema::hasTable('sessions') returned: " . ($exists ? 'TRUE' : 'FALSE') . "\n";
    
} catch (\Exception $e) {
    echo "Error connecting to DB: " . $e->getMessage() . "\n";
}
