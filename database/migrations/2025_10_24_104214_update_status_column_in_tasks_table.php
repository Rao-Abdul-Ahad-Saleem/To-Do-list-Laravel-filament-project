<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update all NULL or empty statuses to 'pending'
        DB::table('tasks')
            ->whereNull('status')
            ->orWhere('status', '')
            ->update(['status' => 'pending']);
    }

    public function down(): void
    {
        // Optional rollback: set all 'pending' back to NULL
        DB::table('tasks')
            ->where('status', 'pending')
            ->update(['status' => null]);
    }
};
