<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Doctrine DBAL can't change enum columns, so use plain SQL on MySQL
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE order_status MODIFY status_type ENUM('pending', 'proccessed', 'ready') NOT NULL DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE order_status MODIFY status_type ENUM('pending', 'proccessed', 'ready') NOT NULL");
        }
    }
};
