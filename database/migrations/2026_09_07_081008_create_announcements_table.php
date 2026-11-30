<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 20); // タイトル（日本語20文字まで）
            $table->text('content'); // 内容（1000文字まで）
            $table->date('published_at'); // 掲載日
            $table->date('expires_at'); // 掲載期限
            $table->string('author_department')->nullable(); // 掲載者の部署
            $table->string('author_name'); // 掲載者の名前
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};