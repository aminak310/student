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
        DB::statement("UPDATE articles SET status = 'improved' WHERE status = 'approved'");
        DB::statement("ALTER TABLE articles MODIFY status ENUM('pending', 'improved') NOT NULL DEFAULT 'pending'");
    }
};
