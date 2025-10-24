<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Add your new column definition here
            $table->string('status')->nullable()->after('existing_column_name'); 
            // The ->after() is optional but helps with column order.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Define how to reverse the change (e.g., drop the column)
            $table->dropColumn('status');
        });
    }
};