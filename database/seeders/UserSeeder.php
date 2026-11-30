<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
try {
            // 接続テスト
            DB::connection('mysql_attendance')->getPdo();
            dump('Connection success!'); // ここを修正
        } catch (\Exception $e) {
            dd('Connection failed: ' . $e->getMessage());
        }

        // 初期パスワードのハッシュ化（設計書の初期値: Passw0rd!）
        $defaultPassword = Hash::make('Passw0rd!');

        // 1. ご指定の必須ユーザー（システム部 / is_admin = 1）
        $initialUsers = [
            [
                'employee_number' => 'EMP0001',
                'name' => 'admin_user',
                'full_name' => 'システム 管理者',
                'email' => 'admin@example.com',
                'department' => 'システム部',
                'is_admin' => 1,
                'role' => 'Class_B',
                'show_asset_management' => 1,
                'show_fixed_assets' => 1,
                'show_supply_order' => 1,
                'show_car_reservation' => 1,
            ],
            [
                'employee_number' => 'EMP0002',
                'name' => 'test_user',
                'full_name' => 'Test User',
                'email' => 'test@example.com',
                'department' => 'システム部',
                'is_admin' => 1,
                'role' => 'Class_NA',
                'show_asset_management' => 1,
                'show_fixed_assets' => 1,
                'show_supply_order' => 1,
                'show_car_reservation' => 1,
            ],
        ];

        // 2. 各部署ごとの定義
        $departments = [
            'システム部' => ['code' => 'SYS', 'isAdmin' => 1],
            '総務部'     => ['code' => 'SOM', 'isAdmin' => 0],
            '営業部'     => ['code' => 'EIG', 'isAdmin' => 0],
            '開発部'     => ['code' => 'KAI', 'isAdmin' => 0],
            '製造部'     => ['code' => 'SEI', 'isAdmin' => 0],
        ];

        $empSeq = 3; // 既に使用したEMP0001, EMP0002に続く連番

        // ユーザー作成＆子サイト同期用の共通クロージャ
        $createUserAndSync = function($userData) use ($defaultPassword) {
            // すでに親サイトに存在する場合はスキップ
            if (User::where('email', $userData['email'])->exists()) {
                return;
            }

            // 親サイトに登録
            $user = User::create([
                'employee_number' => $userData['employee_number'],
                'name' => $userData['name'],
                'full_name' => $userData['full_name'],
                'email' => $userData['email'],
                'password' => $defaultPassword,
                'department' => $userData['department'],
                'is_admin' => $userData['is_admin'],
                'role' => $userData['role'],
                'show_asset_management' => $userData['show_asset_management'],
                'show_fixed_assets' => $userData['show_fixed_assets'],
                'show_supply_order' => $userData['show_supply_order'],
                'show_car_reservation' => $userData['show_car_reservation'],
            ]);

            $now = now();
            $employeeNumber = $userData['employee_number'];
            $department = $userData['department'];
            $name = $userData['name'];
            $email = $userData['email'];
            $fullName = $userData['full_name'];
            $role = $userData['role'];
            $isAdmin = $userData['is_admin'];

            // 各子サイトへのデータ同期挿入
            // ※デバッグのため、トライ＆キャッチで例外をログ出力するようにしています
            try {
                // 会議室予約
                DB::connection('mysql_conference')->table('users')->insertOrIgnore([
                    'name' => $name, 
                    'email' => $email, 
                    'password' => $defaultPassword, 
                    'is_admin' => $isAdmin, 
                    'created_at' => $now, 
                    'updated_at' => $now
                ]);
                
                // 資産管理
                DB::connection('mysql_asset')->table('users')->insertOrIgnore([
                    'name' => $name, 
                    'email' => $email, 
                    'employee_number' => $employeeNumber, 
                    'department' => $department, 
                    'password' => $defaultPassword, 
                    'is_admin' => $isAdmin, 
                    'created_at' => $now, 
                    'updated_at' => $now
                ]);
                
                // 勤怠管理システム (users + user_details) ※NOT NULL制約（daily_commute_fee等）を考慮
                DB::connection('mysql_attendance')->table('users')->insertOrIgnore([
                    'employee_code' => $employeeNumber, 
                    'name' => $name, 
                    'department' => $department, 
                    'email' => $email, 
                    'is_admin' => $isAdmin, 
                    'password' => $defaultPassword,
                    'daily_commute_fee' => 0,
                    'paid_leave_remaining' => 10.0,
                    'created_at' => $now, 
                    'updated_at' => $now
                ]);

                $attendanceUserId = DB::connection('mysql_attendance')->table('users')->where('email', $email)->value('id');
                if ($attendanceUserId) {
                    DB::connection('mysql_attendance')->table('user_details')->insertOrIgnore([
                        'user_id' => $attendanceUserId,
                        'employee_code' => $employeeNumber,
                        'name_kanji' => $fullName,
                        'department' => $department,
                        'role' => $role,
                        'commute_fee' => 0,
                        'granted_days' => 10.0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                // 車両管理
                DB::connection('mysql_car')->table('users')->insertOrIgnore([
                    'employee_number' => $employeeNumber, 
                    'department' => $department, 
                    'name' => $name, 
                    'email' => $email, 
                    'password' => $defaultPassword, 
                    'is_admin' => $isAdmin, 
                    'created_at' => $now, 
                    'updated_at' => $now
                ]);
                
                // 固定資産管理
                DB::connection('mysql_fixed_asset')->table('users')->insertOrIgnore([
                    'employee_number' => $employeeNumber, 
                    'name' => $name, 
                    'department' => $department ?? '-', 
                    'email' => $email, 
                    'password' => $defaultPassword, 
                    'role' => $isAdmin ? 'admin' : 'general', 
                    'created_at' => $now, 
                    'updated_at' => $now
                ]);
                
                // プロフィール管理
                DB::connection('mysql_profile')->table('users')->insertOrIgnore([
                    'name' => $name, 
                    'email' => $email, 
                    'is_admin' => $isAdmin, 
                    'password' => $defaultPassword, 
                    'full_name' => $fullName, 
                    'employee_number' => $employeeNumber, 
                    'department' => $department, 
                    'created_at' => $now, 
                    'updated_at' => $now
                ]);
                
                // スケジュール
                DB::connection('mysql_schedule')->table('users')->insertOrIgnore([
                    'name' => $name, 
                    'email' => $email, 
                    'password' => $defaultPassword, 
                    'is_admin' => $isAdmin, 
                    'created_at' => $now, 
                    'updated_at' => $now
                ]);
                
                // 備品・消耗品管理
                DB::connection('mysql_supplies')->table('users')->insertOrIgnore([
                    'employee_id' => $employeeNumber, 
                    'department' => $department, 
                    'name' => $name, 
                    'email' => $email, 
                    'password' => $defaultPassword, 
                    'role' => $isAdmin ? 'admin' : 'general', 
                    'created_at' => $now, 
                    'updated_at' => $now
                ]);
                
                // 訪問者管理
                DB::connection('mysql_visitor')->table('users')->insertOrIgnore([
                    'employee_number' => $employeeNumber, 
                    'department' => $department, 
                    'name' => $name, 
                    'email' => $email, 
                    'password' => $defaultPassword, 
                    'is_admin' => $isAdmin, 
                    'created_at' => $now, 
                    'updated_at' => $now
                ]);
            } catch (\Exception $e) {
                // エラーが発生した場合はログに出力（デバッグ用）
                \Illuminate\Support\Facades\Log::error('Seeder Sync Error: ' . $e->getMessage());
            }
        };

        // 必須ユーザーの登録＆同期
        foreach ($initialUsers as $userData) {
            $createUserAndSync($userData);
        }

        // 各部署ごとのユーザー生成＆同期
        foreach ($departments as $deptName => $deptInfo) {
            $startNum = ($deptName === 'システム部') ? 3 : 1;
            $endNum = 10;

            for ($i = $startNum; $i <= $endNum; $i++) {
                $empNumber = sprintf('EMP%04d', $empSeq++);

                if ($i === 1) {
                    $role = 'Class_B';
                    $roleSuffix = '_b';
                    $fullNameRole = ' 部長';
                } elseif ($i === 2) {
                    $role = 'Class_K';
                    $roleSuffix = '_k';
                    $fullNameRole = ' 係長';
                } else {
                    $role = 'Class_NA';
                    $roleSuffix = '_na' . $i;
                    $fullNameRole = ' 一般' . $i;
                }

                $showFlag = 0;
                if ($deptName === 'システム部' || $i === 1 || $i === 2 || $i === 3) {
                    $showFlag = 1;
                }

                $name = strtolower($deptInfo['code']) . $roleSuffix;
                $email = strtolower($deptInfo['code']) . $roleSuffix . '@example.com';

                $createUserAndSync([
                    'employee_number' => $empNumber,
                    'name' => $name,
                    'full_name' => $deptName . $fullNameRole,
                    'email' => $email,
                    'department' => $deptName,
                    'is_admin' => $deptInfo['isAdmin'],
                    'role' => $role,
                    'show_asset_management' => $showFlag,
                    'show_fixed_assets' => $showFlag,
                    'show_supply_order' => $showFlag,
                    'show_car_reservation' => $showFlag,
                ]);
            }
        }
    }
}