<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PortalSightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. ユーザーデータの登録 (users)
        // 既存のメールアドレスと重複しないよう配慮しつつ指定データを投入
        $users = [
            [
                'employee_number'       => 'EMP001',
                'name'                  => 'admin',
                'full_name'             => 'システム 管理者',
                'furigana'              => 'システム カンリシャ',
                'email'                 => 'admin@example.com',
                'birthday'              => '1980-04-01',
                'address_city'          => '前橋市',
                'department'            => 'システム管理部',
                'joined_date'           => '2020-04-01',
                'email_verified_at'     => now(),
                'password'              => Hash::make('Passw0rd!'),
                'is_admin'              => 1,
                'show_asset_management' => 1,
                'show_fixed_assets'     => 1,
                'show_supply_order'     => 1,
            ],
            [
                'employee_number'       => 'EMP002',
                'name'                  => 'approver',
                'full_name'             => '承認 太郎',
                'furigana'              => 'ショウニン タロウ',
                'email'                 => 'approver@example.com',
                'birthday'              => '1985-06-15',
                'address_city'          => '高崎市',
                'department'            => '管理部',
                'joined_date'           => '2022-04-01',
                'email_verified_at'     => now(),
                'password'              => Hash::make('Passw0rd!'),
                'is_admin'              => 0,
                'show_asset_management' => 1,
                'show_fixed_assets'     => 1,
                'show_supply_order'     => 1,
            ],
            [
                'employee_number'       => 'EMP003',
                'name'                  => 'testuser',
                'full_name'             => 'テスト 花子',
                'furigana'              => 'テスト ハナコ',
                'email'                 => 'test@example.com',
                'birthday'              => '1990-10-20',
                'address_city'          => '前橋市',
                'department'            => '営業部',
                'joined_date'           => '2024-04-01',
                'email_verified_at'     => now(),
                'password'              => Hash::make('Passw0rd!'),
                'is_admin'              => 0,
                'show_asset_management' => 0,
                'show_fixed_assets'     => 0,
                'show_supply_order'     => 0,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']], // メールアドレスをキーに重複を防ぐ
                $userData
            );
        }

        // 2. 内線電話データ登録 (internal_phones)
        DB::table('internal_phones')->insertOrIgnore([
            [
                'id'              => 1,
                'department'      => 'システム管理部',
                'name'            => 'システム管理者',
                'ext_number'      => '027-111-2222',
                'internal_number' => '101',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'id'              => 2,
                'department'      => '管理部',
                'name'            => '承認 太郎',
                'ext_number'      => '027-111-2223',
                'internal_number' => '102',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'id'              => 3,
                'department'      => '営業部',
                'name'            => 'テスト 花子',
                'ext_number'      => '027-111-2224',
                'internal_number' => '103',
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);

        // 3. お知らせデータ登録 (announcements)
        DB::table('announcements')->insertOrIgnore([
            [
                'id'                => 1,
                'title'             => '社内ポータル稼働開始',
                'content'           => '新しい社内ポータルシステム（Portalsight）の運用を開始しました。ご活用ください。',
                'published_at'      => '2026-01-01',
                'expires_at'        => '2026-12-31',
                'author_department' => 'システム管理部',
                'author_name'       => 'システム 管理者',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'id'                => 2,
                'title'             => 'メンテナンスのお知らせ',
                'content'           => '今週末にサーバーの定期メンテナンスを実施します。一時的にアクセスできない時間帯が発生します。',
                'published_at'      => '2026-09-01',
                'expires_at'        => '2026-09-30',
                'author_department' => 'システム管理部',
                'author_name'       => 'システム 管理者',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);
    }
}