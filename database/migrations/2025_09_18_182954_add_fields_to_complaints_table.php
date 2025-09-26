<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->enum('category', ['food_quality', 'service', 'delivery', 'payment', 'other'])->default('other')->after('email');
            $table->enum('status', ['pending', 'in_progress', 'resolved'])->default('pending')->after('description');
            $table->text('admin_notes')->nullable()->after('status');
            $table->timestamp('resolved_at')->nullable()->after('admin_notes');
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'category', 'status', 'admin_notes', 'resolved_at']);
        });
    }
};