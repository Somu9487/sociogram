<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Isse 'posts' table mein 'deleted_at' column add ho jayega.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // adds deleted_at column
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     * Rollback karne par 'deleted_at' column remove ho jayega.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // drops deleted_at column
            $table->dropSoftDeletes();
        });
    }
};
