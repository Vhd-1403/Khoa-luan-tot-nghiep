<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_order_details', function (Blueprint $table) {
            if (Schema::hasColumn('purchase_order_details', 'price')) {
                $table->dropColumn('price');
            }
            if (!Schema::hasColumn('purchase_order_details', 'import_price')) {
                $table->decimal('import_price', 15, 2)->nullable()->after('quantity');
            }
        });

        Schema::table('stock_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_logs', 'remaining_stock')) {
                $table->integer('remaining_stock')->nullable()->after('quantity');
            }
            if (!Schema::hasColumn('stock_logs', 'note')) {
                $table->string('note')->nullable()->after('remaining_stock');
            }
            if (!Schema::hasColumn('stock_logs', 'reference_id')) {
                $table->unsignedBigInteger('reference_id')->nullable()->after('note');
            }
            if (Schema::hasColumn('stock_logs', 'reason')) {
                $table->dropColumn('reason');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_order_details', function (Blueprint $table) {
            if (Schema::hasColumn('purchase_order_details', 'import_price')) {
                $table->dropColumn('import_price');
            }
            if (!Schema::hasColumn('purchase_order_details', 'price')) {
                $table->decimal('price', 15, 2)->nullable()->after('quantity');
            }
        });

        Schema::table('stock_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_logs', 'reason')) {
                $table->string('reason')->nullable()->after('quantity');
            }
            $table->dropColumn(['remaining_stock', 'note', 'reference_id']);
        });
    }
};
