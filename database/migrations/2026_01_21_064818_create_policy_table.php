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
        Schema::create('policy', function (Blueprint $table) {
          $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->references('id')->on('admins')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sub_heading');
            $table->string('image');
            $table->longText('description');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('policy');
    }
};
