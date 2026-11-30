<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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