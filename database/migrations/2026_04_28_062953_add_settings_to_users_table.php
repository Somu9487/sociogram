<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        if (!Schema::hasColumn('users', 'is_private')) {
            $table->boolean('is_private')->default(false)->after('password');
        }
        if (!Schema::hasColumn('users', 'theme')) {
            $table->string('theme')->default('light')->after('is_private');
        }
    });
}

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_private', 'theme']);
        });
    }
};
