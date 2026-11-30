<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_calendars', function (Blueprint $table) {
            $table->id();
            $table->date('date'); // 日付
            $table->string('title', 50); // タイトル
            $table->string('category', 20); // 種別（例：休日、社内行事、会議など）
            $table->text('description')->nullable(); // 内容
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_calendars');
    }
};