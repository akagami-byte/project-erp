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
        Schema::table('sales', function (Blueprint $table) {
            $table->enum('payment_status', ['UNPAID', 'PAID'])
                ->default('UNPAID')
                ->after('total');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->string('midtrans_order_id')
                ->nullable()
                ->after('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['midtrans_order_id', 'payment_status']);
        });
    }
};
