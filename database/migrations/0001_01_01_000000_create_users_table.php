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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                  // ユーザー名（ログインID等）
            $table->string('email')->unique();                       // メールアドレス
            $table->timestamp('email_verified_at')->nullable();      // メール認証日時
            $table->string('password');                              // パスワード
            
            // 組織・ロール・プロフィール情報（統合）
            $table->string('employee_number', 50)->nullable()->unique(); // 社員番号
            $table->string('full_name')->nullable();                 // 氏名（フルネーム）
            $table->string('furigana')->nullable();                  // フリガナ
            $table->date('birthday')->nullable();                    // 生年月日
            $table->string('address_city')->nullable();              // 居住地（市区町村）
            $table->string('department')->nullable();                // 所属部署（システム部、総務部、営業部、開発部、製造部）
            $table->string('role', 20)->nullable();        // 職域（Class_B: 部長職以上, Class_K: 係長職以上〜部長職未満, Class_NA: 一般職）
            $table->date('joined_date')->nullable();                 // 入社日
            
            // 権限および各子サイト表示フラグ（統合）
            $table->boolean('is_admin')->default(0);                 // 管理者権限（システム部所属の場合は自動で1）
            $table->boolean('show_asset_management')->default(0);    // 資産管理・ライセンス管理表示フラグ
            $table->boolean('show_fixed_assets')->default(0);        // 固定資産管理表示フラグ
            $table->boolean('show_supply_order')->default(0);        // 備品・消耗品管理表示フラグ
            $table->boolean('show_car_reservation')->default(0);     // 社用車予約表示フラグ

            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};