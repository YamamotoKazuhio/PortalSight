<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('period_start')->nullable();
            $table->string('period_end')->nullable();
            $table->string('project_name')->nullable();
            $table->string('phase')->nullable();
            $table->text('achievements')->nullable(); // JSONなどでスキルや作業項目を保持している場合に対応
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('careers');
    }
};