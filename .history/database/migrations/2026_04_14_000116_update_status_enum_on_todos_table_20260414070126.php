<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        DB::statement("ALTER TABLE todos MODIFY status ENUM('pending','in_progress','done','expired') NOT NULL");
    }

    public function down()
    {
        DB::statement("ALTER TABLE todos MODIFY status ENUM('pending','in_progress','done') NOT NULL");
    }
};
