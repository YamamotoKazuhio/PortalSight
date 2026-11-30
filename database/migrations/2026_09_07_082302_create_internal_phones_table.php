<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internal_phones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete(); // 全社員ユーザー管理(users)との紐付け
            $table->string('department')->nullable(); // 部署名（users連携・互換維持）
            $table->string('name')->nullable(); // 氏名（users連携・互換維持）
            $table->string('ext_number')->nullable(); // 外線番号
            $table->string('internal_number')->nullable(); // 内線番号
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_phones');
    }
};