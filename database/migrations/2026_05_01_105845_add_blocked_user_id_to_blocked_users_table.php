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
        Schema::table('blocked_users', function (Blueprint $table) {
            $table->foreignId('blocked_user_id')
                  ->after('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blocked_users', function (Blueprint $table) {
            $table->dropForeign(['blocked_user_id']);
            $table->dropColumn('blocked_user_id');
        });
    }
};
