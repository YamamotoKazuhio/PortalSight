<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // 社員番号で絞り込み
        if ($request->filled('employee_number')) {
            $query->where('employee_number', 'like', '%' . $request->employee_number . '%');
        }

        // ユーザー名で絞り込み
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // 氏名で絞り込み
        if ($request->filled('full_name')) {
            $query->where('full_name', 'like', '%' . $request->full_name . '%');
        }

        // メールアドレスで絞り込み
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        // 部署名プルダウンで絞り込み
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // 職域プルダウンで絞り込み
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();

        // 検索プルダウン用の部署一覧・職域一覧を取得（重複なし）
        $departments = User::whereNotNull('department')->distinct()->pluck('department');
        $roles = User::whereNotNull('role')->distinct()->pluck('role');

        return view('admin.users.index', compact('users', 'departments', 'roles'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'employee_number' => ['nullable', 'string', 'max:50', 'unique:users'],
            'full_name' => ['nullable', 'string', 'max:255'],
            'furigana' => ['nullable', 'string', 'max:255'],
            'birthday' => ['nullable', 'date'],
            'address_city' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'in:Class_B,Class_K,Class_NA'], // 職域（Class_B, Class_K, Class_NA）
            'joined_date' => ['nullable', 'date'],
            'show_asset_management' => ['boolean'],
            'show_fixed_assets' => ['boolean'],
            'show_supply_order' => ['boolean'],
            'show_car_reservation' => ['boolean'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.unique' => '登録しようとしているメールアドレスは、親サイト(PortalSight)で既に登録されています。',
            'employee_number.unique' => '入力された社員番号は、親サイト(PortalSight)で既に登録されています。',
            'name.required' => 'ユーザー名は必須です。',
            'email.required' => 'メールアドレスは必須です。',
            'email.email' => '有効なメールアドレス形式を入力してください。',
            'password.required' => '初期パスワードは必須です。',
            'password.min' => '初期パスワードは8文字以上で入力してください。',
        ]);

        $email = $validated['email'];
        $employeeNumber = $validated['employee_number'] ?? null;
        $department = $validated['department'] ?? null;

        // ==========================================
        // 2.2 管理者権限（is_admin）の自動連動
        // システム部所属の場合は 1、それ以外は 0
        // ==========================================
        $is_admin = ($department === 'システム部') ? 1 : 0;

        // ==========================================
        // 1. 各子サイトのメールアドレス重複チェック
        // ==========================================
        if (DB::connection('mysql_conference')->table('users')->where('email', $email)->exists()) {
            return back()->withErrors(['email' => '登録しようとしているメールアドレスは、会議室予約システムで既に登録されています。'])->withInput();
        }
        if (DB::connection('mysql_asset')->table('users')->where('email', $email)->exists()) {
            return back()->withErrors(['email' => '登録しようとしているメールアドレスは、資産管理システムで既に登録されています。'])->withInput();
        }
        if (DB::connection('mysql_attendance')->table('users')->where('email', $email)->exists()) {
            return back()->withErrors(['email' => '登録しようとしているメールアドレスは、勤怠管理システムで既に登録されています。'])->withInput();
        }
        if (DB::connection('mysql_car')->table('users')->where('email', $email)->exists()) {
            return back()->withErrors(['email' => '登録しようとしているメールアドレスは、車両管理システムで既に登録されています。'])->withInput();
        }
        if (DB::connection('mysql_fixed_asset')->table('users')->where('email', $email)->exists()) {
            return back()->withErrors(['email' => '登録しようとしているメールアドレスは、固定資産管理システムで既に登録されています。'])->withInput();
        }
        if (DB::connection('mysql_profile')->table('users')->where('email', $email)->exists()) {
            return back()->withErrors(['email' => '登録しようとしているメールアドレスは、プロフィール管理システムで既に登録されています。'])->withInput();
        }
        if (DB::connection('mysql_schedule')->table('users')->where('email', $email)->exists()) {
            return back()->withErrors(['email' => '登録しようとしているメールアドレスは、スケジュールアプリで既に登録されています。'])->withInput();
        }
        if (DB::connection('mysql_supplies')->table('users')->where('email', $email)->exists()) {
            return back()->withErrors(['email' => '登録しようとしているメールアドレスは、備品・消耗品管理システムで既に登録されています。'])->withInput();
        }
        if (DB::connection('mysql_visitor')->table('users')->where('email', $email)->exists()) {
            return back()->withErrors(['email' => '登録しようとしているメールアドレスは、訪問者管理システムで既に登録されています。'])->withInput();
        }

        // ==========================================
        // 2. 各子サイトの社員番号重複チェック
        // ==========================================
        if (!empty($employeeNumber)) {
            if (DB::connection('mysql_asset')->table('users')->where('employee_number', $employeeNumber)->exists()) {
                return back()->withErrors(['employee_number' => '入力された社員番号は、資産管理システムで既に登録されています。'])->withInput();
            }
            if (DB::connection('mysql_attendance')->table('users')->where('employee_code', $employeeNumber)->exists()) {
                return back()->withErrors(['employee_number' => '入力された社員番号は、勤怠管理システムで既に登録されています。'])->withInput();
            }
            if (DB::connection('mysql_car')->table('users')->where('employee_number', $employeeNumber)->exists()) {
                return back()->withErrors(['employee_number' => '入力された社員番号は、車両管理システムで既に登録されています。'])->withInput();
            }
            if (DB::connection('mysql_fixed_asset')->table('users')->where('employee_number', $employeeNumber)->exists()) {
                return back()->withErrors(['employee_number' => '入力された社員番号は、固定資産管理システムで既に登録されています。'])->withInput();
            }
            if (DB::connection('mysql_profile')->table('users')->where('employee_number', $employeeNumber)->exists()) {
                return back()->withErrors(['employee_number' => '入力された社員番号は、プロフィール管理システムで既に登録されています。'])->withInput();
            }
            if (DB::connection('mysql_supplies')->table('users')->where('employee_id', $employeeNumber)->exists()) {
                return back()->withErrors(['employee_number' => '入力された社員番号は、備品・消耗品管理システムで既に登録されています。'])->withInput();
            }
            if (DB::connection('mysql_visitor')->table('users')->where('employee_number', $employeeNumber)->exists()) {
                return back()->withErrors(['employee_number' => '入力された社員番号は、訪問者管理システムで既に登録されています。'])->withInput();
            }
        }

        // ==========================================
        // 3. 実際の登録処理
        // ==========================================
        $plainPassword = $validated['password'];
        $hashedPassword = bcrypt($plainPassword);

        $show_asset_management = $request->has('show_asset_management') ? 1 : 0;
        $show_fixed_assets = $request->has('show_fixed_assets') ? 1 : 0;
        $show_supply_order = $request->has('show_supply_order') ? 1 : 0;
        $show_car_reservation = $request->has('show_car_reservation') ? 1 : 0;

        $joinedDate = $validated['joined_date'] ?? null;
        $fullName = $validated['full_name'] ?? null;
        $furigana = $validated['furigana'] ?? null;
        $addressCity = $validated['address_city'] ?? null;
        $role = $validated['role'] ?? null;

        DB::transaction(function () use ($validated, $hashedPassword, $is_admin, $show_asset_management, $show_fixed_assets, $show_supply_order, $show_car_reservation, $employeeNumber, $department, $joinedDate, $fullName, $furigana, $addressCity, $role) {
            
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'employee_number' => $employeeNumber,
                'full_name' => $fullName,
                'furigana' => $furigana,
                'birthday' => $validated['birthday'] ?? null,
                'address_city' => $addressCity,
                'department' => $department,
                'role' => $role,
                'joined_date' => $joinedDate,
                'is_admin' => $is_admin,
                'show_asset_management' => $show_asset_management,
                'show_fixed_assets' => $show_fixed_assets,
                'show_supply_order' => $show_supply_order,
                'show_car_reservation' => $show_car_reservation,
                'password' => $hashedPassword,
            ]);

            $now = now();

            DB::connection('mysql_conference')->table('users')->insert([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $hashedPassword,
                'is_admin' => $is_admin,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::connection('mysql_asset')->table('users')->insert([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'employee_number' => $employeeNumber,
                'department' => $department,
                'password' => $hashedPassword,
                'is_admin' => $is_admin,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // 勤怠管理システム (users + user_details)
            DB::connection('mysql_attendance')->table('users')->insert([
                'employee_code' => $employeeNumber,
                'name' => $validated['name'],
                'department' => $department,
                'onboarding_date' => $joinedDate,
                'email' => $validated['email'],
                'is_admin' => $is_admin,
                'password' => $hashedPassword,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $attendanceUserId = DB::connection('mysql_attendance')->table('users')->where('email', $validated['email'])->value('id');
            if ($attendanceUserId) {
                DB::connection('mysql_attendance')->table('user_details')->insert([
                    'user_id' => $attendanceUserId,
                    'employee_code' => $employeeNumber,
                    'name_kanji' => $fullName,
                    'joined_at' => $joinedDate,
                    'department' => $department,
                    'role' => $role,
                    'address_city' => $addressCity,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::connection('mysql_car')->table('users')->insert([
                'employee_number' => $employeeNumber,
                'department' => $department,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $hashedPassword,
                'is_admin' => $is_admin,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::connection('mysql_fixed_asset')->table('users')->insert([
                'employee_number' => $employeeNumber,
                'name' => $validated['name'],
                'department' => $department ?? '-',
                'email' => $validated['email'],
                'password' => $hashedPassword,
                'role' => $is_admin ? 'admin' : 'general',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::connection('mysql_profile')->table('users')->insert([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'is_admin' => $is_admin,
                'password' => $hashedPassword,
                'full_name' => $fullName,
                'furigana' => $furigana,
                'employee_number' => $employeeNumber,
                'department' => $department,
                'joined_date' => $joinedDate,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::connection('mysql_schedule')->table('users')->insert([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $hashedPassword,
                'is_admin' => $is_admin,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::connection('mysql_supplies')->table('users')->insert([
                'employee_id' => $employeeNumber,
                'department' => $department,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $hashedPassword,
                'role' => $is_admin ? 'admin' : 'general',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::connection('mysql_visitor')->table('users')->insert([
                'employee_number' => $employeeNumber,
                'department' => $department,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $hashedPassword,
                'is_admin' => $is_admin,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        return redirect()->route('admin.users.index')->with('success', '親サイトおよび各子サイトにユーザーを登録しました。');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'employee_number' => ['nullable', 'string', 'max:50', 'unique:users,employee_number,' . $user->id],
            'full_name' => ['nullable', 'string', 'max:255'],
            'furigana' => ['nullable', 'string', 'max:255'],
            'birthday' => ['nullable', 'date'],
            'address_city' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'in:Class_B,Class_K,Class_NA'],
            'joined_date' => ['nullable', 'date'],
            'show_asset_management' => ['boolean'],
            'show_fixed_assets' => ['boolean'],
            'show_supply_order' => ['boolean'],
            'show_car_reservation' => ['boolean'],
        ], [
            'email.unique' => '登録しようとしているメールアドレスは、親サイト(PortalSight)で既に登録されています。',
            'employee_number.unique' => '入力された社員番号は、親サイト(PortalSight)で既に登録されています。',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => ['string', 'min:8']]);
            $validated['password'] = bcrypt($request->password);
        }

        // ==========================================
        // 2.2 管理者権限（is_admin）の自動連動（更新時）
        // ==========================================
        $department = $validated['department'] ?? null;
        $validated['is_admin'] = ($department === 'システム部') ? 1 : 0;

        $validated['show_asset_management'] = $request->has('show_asset_management') ? 1 : 0;
        $validated['show_fixed_assets'] = $request->has('show_fixed_assets') ? 1 : 0;
        $validated['show_supply_order'] = $request->has('show_supply_order') ? 1 : 0;
        $validated['show_car_reservation'] = $request->has('show_car_reservation') ? 1 : 0;

        $oldEmail = $user->email; // 変更前のメールアドレス（検索キーとして使用）
        $newEmail = $validated['email'];
        $employeeNumber = $validated['employee_number'] ?? null;
        $joinedDate = $validated['joined_date'] ?? null;
        $fullName = $validated['full_name'] ?? null;
        $furigana = $validated['furigana'] ?? null;
        $addressCity = $validated['address_city'] ?? null;
        $role = $validated['role'] ?? null;
        $passwordToUpdate = $validated['password'] ?? $user->password; // パスワード変更時のみ更新

        DB::transaction(function () use ($user, $validated, $oldEmail, $newEmail, $employeeNumber, $department, $joinedDate, $fullName, $furigana, $addressCity, $role, $passwordToUpdate) {
            
            // 1. 親サイト更新
            $user->update($validated);

            $now = now();

            // 2. 各子サイトの更新（存在しない場合は新規挿入）
            DB::connection('mysql_conference')->table('users')->updateOrInsert(
                ['email' => $oldEmail],
                [
                    'name' => $validated['name'],
                    'email' => $newEmail,
                    'password' => $passwordToUpdate,
                    'is_admin' => $validated['is_admin'],
                    'updated_at' => $now,
                ]
            );

            DB::connection('mysql_asset')->table('users')->updateOrInsert(
                ['email' => $oldEmail],
                [
                    'name' => $validated['name'],
                    'email' => $newEmail,
                    'employee_number' => $employeeNumber,
                    'department' => $department,
                    'password' => $passwordToUpdate,
                    'is_admin' => $validated['is_admin'],
                    'updated_at' => $now,
                ]
            );

            // 勤怠管理システム (users + user_details) の更新・挿入
            DB::connection('mysql_attendance')->table('users')->updateOrInsert(
                ['email' => $oldEmail],
                [
                    'employee_code' => $employeeNumber,
                    'name' => $validated['name'],
                    'department' => $department,
                    'onboarding_date' => $joinedDate,
                    'email' => $newEmail,
                    'is_admin' => $validated['is_admin'],
                    'password' => $passwordToUpdate,
                    'updated_at' => $now,
                ]
            );
            $attendanceUserId = DB::connection('mysql_attendance')->table('users')->where('email', $newEmail)->value('id');
            if ($attendanceUserId) {
                DB::connection('mysql_attendance')->table('user_details')->updateOrInsert(
                    ['user_id' => $attendanceUserId],
                    [
                        'employee_code' => $employeeNumber,
                        'name_kanji' => $fullName,
                        'joined_at' => $joinedDate,
                        'department' => $department,
                        'role' => $role,
                        'address_city' => $addressCity,
                        'updated_at' => $now,
                    ]
                );
            }

            DB::connection('mysql_car')->table('users')->updateOrInsert(
                ['email' => $oldEmail],
                [
                    'employee_number' => $employeeNumber,
                    'department' => $department,
                    'name' => $validated['name'],
                    'email' => $newEmail,
                    'password' => $passwordToUpdate,
                    'is_admin' => $validated['is_admin'],
                    'updated_at' => $now,
                ]
            );

            DB::connection('mysql_fixed_asset')->table('users')->updateOrInsert(
                ['email' => $oldEmail],
                [
                    'employee_number' => $employeeNumber,
                    'name' => $validated['name'],
                    'department' => $department ?? '-',
                    'email' => $newEmail,
                    'password' => $passwordToUpdate,
                    'role' => $validated['is_admin'] ? 'admin' : 'general',
                    'updated_at' => $now,
                ]
            );

            DB::connection('mysql_profile')->table('users')->updateOrInsert(
                ['email' => $oldEmail],
                [
                    'name' => $validated['name'],
                    'email' => $newEmail,
                    'is_admin' => $validated['is_admin'],
                    'password' => $passwordToUpdate,
                    'full_name' => $fullName,
                    'furigana' => $furigana,
                    'employee_number' => $employeeNumber,
                    'department' => $department,
                    'joined_date' => $joinedDate,
                    'updated_at' => $now,
                ]
            );

            DB::connection('mysql_schedule')->table('users')->updateOrInsert(
                ['email' => $oldEmail],
                [
                    'name' => $validated['name'],
                    'email' => $newEmail,
                    'password' => $passwordToUpdate,
                    'is_admin' => $validated['is_admin'],
                    'updated_at' => $now,
                ]
            );

            DB::connection('mysql_supplies')->table('users')->updateOrInsert(
                ['email' => $oldEmail],
                [
                    'employee_id' => $employeeNumber,
                    'department' => $department,
                    'name' => $validated['name'],
                    'email' => $newEmail,
                    'password' => $passwordToUpdate,
                    'role' => $validated['is_admin'] ? 'admin' : 'general',
                    'updated_at' => $now,
                ]
            );

            DB::connection('mysql_visitor')->table('users')->updateOrInsert(
                ['email' => $oldEmail],
                [
                    'employee_number' => $employeeNumber,
                    'department' => $department,
                    'name' => $validated['name'],
                    'email' => $newEmail,
                    'password' => $passwordToUpdate,
                    'is_admin' => $validated['is_admin'],
                    'updated_at' => $now,
                ]
            );
        });

        return redirect()->route('admin.users.index')->with('success', 'ユーザー情報を更新しました。');
    }

    public function destroy(User $user)
    {
        $email = $user->email;

        DB::transaction(function () use ($user, $email) {
            // 1. 親サイトから削除
            $user->delete();

            // 2. 各子サイトからメールアドレスをキーに削除
            DB::connection('mysql_conference')->table('users')->where('email', $email)->delete();
            DB::connection('mysql_asset')->table('users')->where('email', $email)->delete();
            
            // 勤怠管理システム (user_details も含めて削除)
            $attendanceUserId = DB::connection('mysql_attendance')->table('users')->where('email', $email)->value('id');
            if ($attendanceUserId) {
                DB::connection('mysql_attendance')->table('user_details')->where('user_id', $attendanceUserId)->delete();
            }
            DB::connection('mysql_attendance')->table('users')->where('email', $email)->delete();

            DB::connection('mysql_car')->table('users')->where('email', $email)->delete();
            DB::connection('mysql_fixed_asset')->table('users')->where('email', $email)->delete();
            DB::connection('mysql_profile')->table('users')->where('email', $email)->delete();
            DB::connection('mysql_schedule')->table('users')->where('email', $email)->delete();
            DB::connection('mysql_supplies')->table('users')->where('email', $email)->delete();
            DB::connection('mysql_visitor')->table('users')->where('email', $email)->delete();
        });

        return redirect()->route('admin.users.index')->with('success', 'ユーザーを削除しました。');
    }

    // --- CSVエクスポート ---
    public function export()
    {
        $filename = 'users_' . date('Y-m-d_H-i-s') . '.csv';
        $users = User::all();

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'ID', 'ユーザー名', 'メールアドレス', '社員番号', '氏名', 'フリガナ', 
            '生年月日', '住所(市区町村)', '部署', '職域(Class)', '入社日', '管理者権限', 
            '資産管理権限', '固定資産権限', '備品・消耗品権限', '社用車権限'
        ];

        $callback = function() use($users, $columns) {
            $file = fopen('php://output', 'w');
            // Excelで文字化けしないようにBOMを付与
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns);

            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->employee_number,
                    $user->full_name,
                    $user->furigana,
                    $user->birthday,
                    $user->address_city,
                    $user->department,
                    $user->role,
                    $user->joined_date,
                    $user->is_admin ? 1 : 0,
                    $user->show_asset_management ? 1 : 0,
                    $user->show_fixed_assets ? 1 : 0,
                    $user->show_supply_order ? 1 : 0,
                    $user->show_car_reservation ? 1 : 0,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // --- CSVインポート ---
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ], [
            'csv_file.required' => 'インポートするCSVファイルを指定してください。',
            'csv_file.mimes' => 'ファイル形式はCSV（.csv または .txt）を指定してください。',
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();

        $data = array_map('str_getcsv', file($path));
        if (count($data) <= 1) {
            return back()->withErrors(['csv_file' => 'CSVファイルにデータが含まれていません。']);
        }

        // ヘッダー行をスキップ
        array_shift($data);
        $importedCount = 0;

        foreach ($data as $row) {
            if (count($row) < 3) continue;

            $name = $row[1] ?? null;
            $email = $row[2] ?? null;
            if (empty($email) || empty($name)) continue;

            // すでに親サイトに存在する場合は重複としてスキップ
            if (User::where('email', $email)->exists()) {
                continue;
            }

            $employeeNumber = $row[3] ?? null;
            $fullName = $row[4] ?? null;
            $furigana = $row[5] ?? null;
            $birthday = !empty($row[6]) ? $row[6] : null;
            $addressCity = $row[7] ?? null;
            $department = $row[8] ?? null;
            $role = $row[9] ?? null;
            $joinedDate = !empty($row[10]) ? $row[10] : null;
            
            // 部署がシステム部の場合は強制的に管理者権限(1)、それ以外は(0)
            $isAdmin = ($department === 'システム部') ? 1 : 0;

            $showAsset = isset($row[12]) ? (int)$row[12] : 0;
            $showFixed = isset($row[13]) ? (int)$row[13] : 0;
            $showSupply = isset($row[14]) ? (int)$row[14] : 0;
            $showCar = isset($row[15]) ? (int)$row[15] : 0;

            $defaultPassword = Hash::make('password123'); // インポート時のデフォルトパスワード
            $now = now();

            DB::transaction(function () use ($name, $email, $employeeNumber, $fullName, $furigana, $birthday, $addressCity, $department, $role, $joinedDate, $isAdmin, $showAsset, $showFixed, $showSupply, $showCar, $defaultPassword, $now) {
                // 1. 親サイトに登録
                User::create([
                    'name' => $name,
                    'email' => $email,
                    'employee_number' => $employeeNumber,
                    'full_name' => $fullName,
                    'furigana' => $furigana,
                    'birthday' => $birthday,
                    'address_city' => $addressCity,
                    'department' => $department,
                    'role' => $role,
                    'joined_date' => $joinedDate,
                    'is_admin' => $isAdmin,
                    'show_asset_management' => $showAsset,
                    'show_fixed_assets' => $showFixed,
                    'show_supply_order' => $showSupply,
                    'show_car_reservation' => $showCar,
                    'password' => $defaultPassword,
                ]);

                // 2. 各子サイトに登録
                DB::connection('mysql_conference')->table('users')->insertOrIgnore(['name' => $name, 'email' => $email, 'password' => $defaultPassword, 'is_admin' => $isAdmin, 'created_at' => $now, 'updated_at' => $now]);
                DB::connection('mysql_asset')->table('users')->insertOrIgnore(['name' => $name, 'email' => $email, 'employee_number' => $employeeNumber, 'department' => $department, 'password' => $defaultPassword, 'is_admin' => $isAdmin, 'created_at' => $now, 'updated_at' => $now]);
                
                // 勤怠管理システム (users + user_details)
                DB::connection('mysql_attendance')->table('users')->insertOrIgnore(['employee_code' => $employeeNumber, 'name' => $name, 'department' => $department, 'onboarding_date' => $joinedDate, 'email' => $email, 'is_admin' => $isAdmin, 'password' => $defaultPassword, 'created_at' => $now, 'updated_at' => $now]);
                $attendanceUserId = DB::connection('mysql_attendance')->table('users')->where('email', $email)->value('id');
                if ($attendanceUserId) {
                    DB::connection('mysql_attendance')->table('user_details')->insertOrIgnore([
                        'user_id' => $attendanceUserId,
                        'employee_code' => $employeeNumber,
                        'name_kanji' => $fullName,
                        'joined_at' => $joinedDate,
                        'department' => $department,
                        'role' => $role,
                        'address_city' => $addressCity,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                DB::connection('mysql_car')->table('users')->insertOrIgnore(['employee_number' => $employeeNumber, 'department' => $department, 'name' => $name, 'email' => $email, 'password' => $defaultPassword, 'is_admin' => $isAdmin, 'created_at' => $now, 'updated_at' => $now]);
                DB::connection('mysql_fixed_asset')->table('users')->insertOrIgnore(['employee_number' => $employeeNumber, 'name' => $name, 'department' => $department ?? '-', 'email' => $email, 'password' => $defaultPassword, 'role' => $isAdmin ? 'admin' : 'general', 'created_at' => $now, 'updated_at' => $now]);
                DB::connection('mysql_profile')->table('users')->insertOrIgnore(['name' => $name, 'email' => $email, 'is_admin' => $isAdmin, 'password' => $defaultPassword, 'full_name' => $fullName, 'furigana' => $furigana, 'employee_number' => $employeeNumber, 'department' => $department, 'joined_date' => $joinedDate, 'created_at' => $now, 'updated_at' => $now]);
                DB::connection('mysql_schedule')->table('users')->insertOrIgnore(['name' => $name, 'email' => $email, 'password' => $defaultPassword, 'is_admin' => $isAdmin, 'created_at' => $now, 'updated_at' => $now]);
                DB::connection('mysql_supplies')->table('users')->insertOrIgnore(['employee_id' => $employeeNumber, 'department' => $department, 'name' => $name, 'email' => $email, 'password' => $defaultPassword, 'role' => $isAdmin ? 'admin' : 'general', 'created_at' => $now, 'updated_at' => $now]);
                DB::connection('mysql_visitor')->table('users')->insertOrIgnore(['employee_number' => $employeeNumber, 'department' => $department, 'name' => $name, 'email' => $email, 'password' => $defaultPassword, 'is_admin' => $isAdmin, 'created_at' => $now, 'updated_at' => $now]);
            });

            $importedCount++;
        }

        return redirect()->route('admin.users.index')->with('success', "CSVインポートが完了しました（新規追加: {$importedCount}件）。※初期パスワードは password123 に設定されています。");
    }
}