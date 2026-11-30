<?php

namespace App\Http\Controllers;

use App\Models\InternalPhone;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InternalPhoneController extends Controller
{
    public function index(Request $request)
    {
        $query = InternalPhone::query()->with('user');

        // 部署名（プルダウン選択）で絞り込み
        if ($request->filled('department')) {
            $dept = $request->department;
            $query->where(function ($q) use ($dept) {
                $q->where('department', $dept)
                  ->orWhereHas('user', function ($uq) use ($dept) {
                      $uq->where('department', $dept);
                  });
            });
        }

        // 役職（プルダウン選択: class_b / class_k / class_na）で絞り込み
        if ($request->filled('role')) {
            $selectedRole = strtolower((string) $request->role);
            $query->whereHas('user', function ($uq) use ($selectedRole) {
                $uq->whereRaw('LOWER(role) = ?', [$selectedRole]);
            });
        }

        // 氏名（テキスト入力）で部分一致検索
        if ($request->filled('name')) {
            $name = $request->name;
            $query->where(function ($q) use ($name) {
                $q->where('name', 'like', "%{$name}%")
                  ->orWhereHas('user', function ($uq) use ($name) {
                      $uq->where('full_name', 'like', "%{$name}%")
                         ->orWhere('name', 'like', "%{$name}%");
                  });
            });
        }

        $phones = $query->orderBy('id')->paginate(15);

        // 部署名プルダウン候補（users優先・internal_phonesの重複除外）
        $userDepartments = User::whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->pluck('department');

        $phoneDepartments = InternalPhone::whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->pluck('department');

        $departments = $userDepartments
            ->merge($phoneDepartments)
            ->unique()
            ->sort()
            ->values();

        // 役職プルダウン選択肢
        $roleOptions = [
            'class_b'  => 'B級職',
            'class_k'  => 'k級職',
            'class_na' => '一般職',
        ];

        return view('internal-phones.index', compact('phones', 'departments', 'roleOptions'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        $users = User::orderBy('department')->orderBy('id')->get();

        return view('internal-phones.create', compact('users'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'ext_number' => 'nullable|string|max:30',
            'internal_number' => 'nullable|string|max:30',
        ]);

        $user = User::findOrFail($validated['user_id']);

        InternalPhone::create([
            'user_id' => $user->id,
            'department' => $user->department ?? '',
            'name' => $user->full_name ?? $user->name,
            'ext_number' => $validated['ext_number'] ?? null,
            'internal_number' => $validated['internal_number'] ?? null,
        ]);

        return redirect()->route('internal-phones.index')->with('success', '社内電話番号を登録しました。');
    }

    public function edit(InternalPhone $internalPhone)
    {
        $this->authorizeAdmin();
        $users = User::orderBy('department')->orderBy('id')->get();

        return view('internal-phones.edit', compact('internalPhone', 'users'));
    }

    public function update(Request $request, InternalPhone $internalPhone)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'ext_number' => 'nullable|string|max:30',
            'internal_number' => 'nullable|string|max:30',
        ]);

        $user = User::findOrFail($validated['user_id']);

        $internalPhone->update([
            'user_id' => $user->id,
            'department' => $user->department ?? '',
            'name' => $user->full_name ?? $user->name,
            'ext_number' => $validated['ext_number'] ?? null,
            'internal_number' => $validated['internal_number'] ?? null,
        ]);

        return redirect()->route('internal-phones.index')->with('success', '社内電話番号を更新しました。');
    }

    public function destroy(InternalPhone $internalPhone)
    {
        $this->authorizeAdmin();
        $internalPhone->delete();

        return redirect()->route('internal-phones.index')->with('success', '社内電話番号を削除しました。');
    }

    private function authorizeAdmin()
    {
        $user = Auth::user();
        if (!$user || !isset($user->is_admin) || $user->is_admin != 1) {
            abort(403, '管理者権限が必要です。');
        }
    }
}