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
    Schema::table('order_items', function (Blueprint $table) {
        $table->renameColumn('subtotal', 'price');
        $table->decimal('price', 8, 2)->change(); // Change precision if needed
        $table->integer('quantity')->default(null)->change(); // Remove default
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
