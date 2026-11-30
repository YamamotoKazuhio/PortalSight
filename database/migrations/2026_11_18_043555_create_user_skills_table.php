<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // スキル管理に必要なカラム（子サイト側の定義に合わせて調整してください）
            $table->unsignedBigInteger('skill_master_id')->nullable();
            $table->string('category')->nullable();
            $table->string('skill_name')->nullable();
            $table->string('years')->nullable();
            $table->integer('level')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_skills');
    }
};