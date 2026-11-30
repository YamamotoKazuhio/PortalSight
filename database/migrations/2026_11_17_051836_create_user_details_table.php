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
        Schema::create('user_details', function (Blueprint $table) {
            $table->id();
            // 親サイトの users テーブルの id と紐付け（外部キー）
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('employee_code', 50)->nullable()->comment('社員番号');
            $table->string('name_kanji', 255)->nullable()->comment('氏名（漢字）');
            $table->date('joined_at')->nullable()->comment('入社日');
            $table->string('department', 255)->nullable()->comment('所属部署');
            $table->string('role', 50)->nullable()->comment('職域（Class_B, Class_K, Class_NA）');
            $table->decimal('commute_fee', 10, 2)->default(0)->comment('通勤費');
            $table->string('address_city', 255)->nullable()->comment('現住所（市町村）');
            $table->string('phone_number', 50)->nullable()->comment('連絡先');
            $table->string('emergency_contact', 50)->nullable()->comment('緊急連絡先');
            $table->string('emergency_relationship', 50)->nullable()->comment('本人との関係');
            $table->decimal('granted_days', 5, 2)->default(0)->comment('有給付与日数');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_details');
    }
};