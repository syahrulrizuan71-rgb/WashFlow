<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $action
 * @property string $module
 * @property string $description
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property array|null $old_values
 * @property array|null $new_values
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 */
class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'description',
        'ip_address',
        'user_agent',
        'old_values',
        'new_values',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function log(
        string $action,
        string $module,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): self {
        $ip = (app()->bound('request') && request()) ? request()->ip() : '127.0.0.1';
        $ua = (app()->bound('request') && request()) ? request()->userAgent() : 'CLI/System';
        $uid = $userId;
        
        try {
            if (!$uid && app()->bound('request') && request() && auth()->check()) {
                $uid = auth()->id();
            }
        } catch (\Throwable $e) {
            $uid = null;
        }

        return self::create([
            'user_id' => $uid,
            'action' => strtoupper($action),
            'module' => strtoupper($module),
            'description' => $description,
            'ip_address' => $ip,
            'user_agent' => $ua,
            'old_values' => $oldValues,
            'new_values' => $newValues,
        ]);
    }
}
