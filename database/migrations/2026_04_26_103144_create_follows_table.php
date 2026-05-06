<?php
// database/migrations/xxxx_xx_xx_create_follows_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    if (!Schema::hasTable('follows')) {
        Schema::create('follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('following_id')->constrained('users')->onDelete('cascade');
            $table->string('status')->default('accepted');
            $table->timestamps();
        });
    }
}

    public function down()
    {
        Schema::dropIfExists('follows');
    }
};
