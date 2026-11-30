<?php

namespace Database\Seeders;

use App\Models\InternalPhone;
use App\Models\User;
use Illuminate\Database\Seeder;

class InternalPhoneSeeder extends Seeder
{
    public function run(): void
    {
        // usersテーブルの全社員を取得（50件すべて）
        $users = User::orderBy('id')->get();

        foreach ($users as $index => $user) {
            $seq = $index + 1;

            InternalPhone::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'department'      => $user->department ?? '',
                    'name'            => $user->full_name ?? $user->name,
                    'ext_number'      => sprintf('03-0000-%04d', $seq),
                    'internal_number' => (string) (100 + $seq),
                ]
            );
        }
    }
}