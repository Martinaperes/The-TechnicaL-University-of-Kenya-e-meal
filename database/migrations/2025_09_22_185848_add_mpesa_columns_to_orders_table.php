<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('checkout_request_id')->nullable()->after('id');
            $table->string('merchant_request_id')->nullable()->after('checkout_request_id');
            $table->string('mpesa_response_code')->nullable()->after('merchant_request_id');
            $table->string('mpesa_response_description')->nullable()->after('mpesa_response_code');
            $table->string('mpesa_transaction_id')->nullable()->after('mpesa_response_description');
            $table->decimal('mpesa_amount', 10, 2)->nullable()->after('mpesa_transaction_id');
            $table->timestamp('mpesa_transaction_date')->nullable()->after('mpesa_amount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'checkout_request_id',
                'merchant_request_id',
                'mpesa_response_code',
                'mpesa_response_description',
                'mpesa_transaction_id',
                'mpesa_amount',
                'mpesa_transaction_date'
            ]);
        });
    }
};