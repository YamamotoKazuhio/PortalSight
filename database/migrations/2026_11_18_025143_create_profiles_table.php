<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            // users テーブルの id と紐付ける外部キー（userが削除されたらプロフィールも削除）
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // 必要に応じたプロフィール項目（例）
            $table->text('bio')->nullable();              // 自己紹介
            $table->string('avatar')->nullable();           // アイコン画像のパスなど
            $table->string('phone_number')->nullable();     // 電話番号
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};