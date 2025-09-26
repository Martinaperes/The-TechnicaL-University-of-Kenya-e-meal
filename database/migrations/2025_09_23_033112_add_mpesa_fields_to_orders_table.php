<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('id'); // Adjust after() as needed
            $table->string('mpesa_result_code')->nullable();
            $table->text('failure_reason')->nullable();
            $table->decimal('amount_paid', 10, 2)->nullable()->default(0);
            $table->timestamp('transaction_date')->nullable();
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'mpesa_result_code', 
                'failure_reason',
                'amount_paid',
                'transaction_date'
            ]);
        });
    }
};