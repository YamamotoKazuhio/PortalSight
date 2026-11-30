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
        $currentUser = Auth::user();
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

        // 役職（プルダウン選択）で絞り込み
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

        $roleOptions = [
            'class_b'  => 'B級職',
            'class_k'  => 'k級職',
            'class_na' => '一般職',
        ];

        $isFullAccess = $this->hasFullAccess($currentUser);
        $canCreate = $isFullAccess;

        return view('internal-phones.index', compact(
            'phones',
            'departments',
            'roleOptions',
            'currentUser',
            'isFullAccess',
            'canCreate'
        ));
    }

    public function create()
    {
        $this->authorizeFullAccess();
        $users = User::orderBy('department')->orderBy('id')->get();

        return view('internal-phones.create', compact('users'));
    }

    public function store(Request $request)
    {
        $this->authorizeFullAccess();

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
        $this->authorizeEdit($internalPhone);
        $internalPhone->load('user');

        return view('internal-phones.edit', compact('internalPhone'));
    }

    public function update(Request $request, InternalPhone $internalPhone)
    {
        $this->authorizeEdit($internalPhone);

        $validated = $request->validate([
            'ext_number' => 'nullable|string|max:30',
            'internal_number' => 'nullable|string|max:30',
        ]);

        $updateData = [
            'ext_number' => $validated['ext_number'] ?? null,
            'internal_number' => $validated['internal_number'] ?? null,
        ];

        if ($internalPhone->user) {
            $updateData['department'] = $internalPhone->user->department ?? '';
            $updateData['name'] = $internalPhone->user->full_name ?? $internalPhone->user->name;
        }

        $internalPhone->update($updateData);

        return redirect()->route('internal-phones.index')->with('success', '社内電話番号を更新しました。');
    }

    public function destroy(InternalPhone $internalPhone)
    {
        $this->authorizeFullAccess();
        $internalPhone->delete();

        return redirect()->route('internal-phones.index')->with('success', '社内電話番号を削除しました。');
    }

    private function hasFullAccess(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return (int) ($user->is_admin ?? 0) === 1 || ($user->department === '総務部');
    }

    private function authorizeFullAccess(): void
    {
        if (!$this->hasFullAccess(Auth::user())) {
            abort(403, '権限がありません。');
        }
    }

    private function authorizeEdit(InternalPhone $phone): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'ログインが必要です。');
        }

        if ($this->hasFullAccess($user)) {
            return;
        }

        $role = strtolower((string) ($user->role ?? ''));
        $targetDept = $phone->user->department ?? $phone->department;

        if (in_array($role, ['class_b', 'class_k'], true)) {
            if ($user->department && $targetDept === $user->department) {
                return;
            }
        }

        if ($role === 'class_na') {
            if ((int) $phone->user_id === (int) $user->id) {
                return;
            }
        }

        abort(403, 'このレコードを編集する権限がありません。');
    }
}