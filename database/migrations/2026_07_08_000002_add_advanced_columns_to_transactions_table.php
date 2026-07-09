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
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('payment_type', 20)->default('postpaid')->after('tax_rate');
            $table->string('payment_status', 20)->default('unpaid')->after('payment_type');
            $table->string('order_status', 30)->default('waiting')->after('payment_status');
            $table->decimal('amount_paid', 10, 2)->default(0.00)->after('order_status');
            $table->decimal('overpayment_amount', 10, 2)->default(0.00)->after('amount_paid');
            $table->integer('queue_number')->default(0)->after('overpayment_amount');
            $table->dateTime('estimated_finish_time')->nullable()->after('queue_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'payment_type',
                'payment_status',
                'order_status',
                'amount_paid',
                'overpayment_amount',
                'queue_number',
                'estimated_finish_time'
            ]);
        });
    }
};
