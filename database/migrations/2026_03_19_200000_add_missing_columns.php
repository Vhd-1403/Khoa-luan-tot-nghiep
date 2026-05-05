<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (!Schema::hasColumn('product_images', 'position')) {
            Schema::table('product_images', function (Blueprint $table) {
                $table->integer('position')->default(0);
            });
        }
        if (!Schema::hasColumn('banners', 'position')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->integer('position')->default(0);
            });
        }
    }

    public function down()
    {
        Schema::table('product_images', function (Blueprint $table) {
            $table->dropColumn('position');
        });
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn('position');
        });
    }
};
