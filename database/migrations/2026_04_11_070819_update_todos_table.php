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
        Schema::table('todos', function (Blueprint $table) {
            // Update existing 'completed' to 'done'
            DB::statement("UPDATE todos SET status = 'done' WHERE status = 'completed'");
            $table->string('attachment')->nullable()->after('due_date');
            $table->enum('status', ['pending', 'in_progress', 'done'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropColumn('attachment');
            // Revert 'done' back to 'completed' if needed
            DB::statement("UPDATE todos SET status = 'completed' WHERE status = 'done'");
            $table->enum('status', ['pending', 'completed'])->default('pending')->change();
        });
    }
};
