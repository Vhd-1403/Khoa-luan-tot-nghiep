<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Use raw SQL to rename the column for Laravel 9 compatibility without doctrine/dbal
        if (Schema::hasColumn('blogs', 'image') && !Schema::hasColumn('blogs', 'thumbnail')) {
            DB::statement('ALTER TABLE blogs CHANGE image thumbnail VARCHAR(255) NULL');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('blogs', 'thumbnail') && !Schema::hasColumn('blogs', 'image')) {
            DB::statement('ALTER TABLE blogs CHANGE thumbnail image VARCHAR(255) NULL');
        }
    }
};
