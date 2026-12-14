<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE articles MODIFY status ENUM('pending', 'approved', 'rejected', 'improved') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("UPDATE articles SET status = 'pending' WHERE status = 'rejected'");
        DB::statement("ALTER TABLE articles MODIFY status ENUM('pending', 'approved', 'improved') NOT NULL DEFAULT 'pending'");
    }
};
