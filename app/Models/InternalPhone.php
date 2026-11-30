<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternalPhone extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department',
        'name',
        'ext_number',
        'internal_number',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 紐づくUserのroleから表示用役職名を返す
     */
    public function getRoleLabelAttribute(): string
    {
        $role = strtolower((string) ($this->user->role ?? ''));

        return match ($role) {
            'class_b' => 'B級職',
            'class_k' => 'k級職',
            'class_na' => '一般職',
            default => '-',
        };
    }

    /**
     * 表示用部署名（User優先、未紐付け時は既存カラムへフォールバック）
     */
    public function getDisplayDepartmentAttribute(): string
    {
        return $this->user->department ?? $this->department ?? '-';
    }

    /**
     * 表示用氏名（Userのfull_name -> name -> 既存nameへフォールバック）
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->user->full_name
            ?? $this->user->name
            ?? $this->name
            ?? '-';
    }

    /**
     * 表示用メールアドレス
     */
    public function getDisplayEmailAttribute(): string
    {
        return $this->user->email ?? '-';
    }
}