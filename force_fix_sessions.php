<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

echo "Starting AGGRESSIVE fix...\n";

try {
    // 1. Raw SQL Drop
    echo "Dropping VIEW 'sessions' if exists (Raw SQL)...\n";
    DB::statement("DROP VIEW IF EXISTS sessions");
    
    echo "Dropping TABLE 'sessions' if exists (Raw SQL)...\n";
    DB::statement("SET FOREIGN_KEY_CHECKS=0;");
    DB::statement("DROP TABLE IF EXISTS sessions");
    DB::statement("SET FOREIGN_KEY_CHECKS=1;");
    
    echo "Drops completed.\n";

    // 2. Create using Schema Builder
    echo "Creating 'sessions' table...\n";
    Schema::create('sessions', function (Blueprint $table) {
        $table->string('id')->primary();
        $table->foreignId('user_id')->nullable()->index();
        $table->string('ip_address', 45)->nullable();
        $table->text('user_agent')->nullable();
        $table->longText('payload');
        $table->integer('last_activity')->index();
    });
    echo "Sessions table created successfully.\n";
    
    // 3. Verify
    if (Schema::hasTable('sessions')) {
        echo "VERIFICATION: Table 'sessions' exists.\n";
    } else {
        echo "VERIFICATION: Table 'sessions' STILL MISSING.\n";
    }

} catch (\Exception $e) {
    echo "CRITICAL ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
