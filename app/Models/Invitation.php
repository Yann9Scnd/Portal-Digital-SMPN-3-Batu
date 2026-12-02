<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Invitation extends Model
{
    protected $fillable = [
        'user_id',
        'invited_by',
        'token_hash',
        'expires_at',
        'accepted_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'accepted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    public function isValid(): bool
    {
        return $this->accepted_at === null && $this->expires_at->isFuture();
    }

    public static function createForUser(User $user, ?User $invitedBy = null): array
    {
        self::where('user_id', $user->id)
            ->whereNull('accepted_at')
            ->delete();

        $plainToken = Str::random(64);
        $invitation = self::create([
            'user_id' => $user->id,
            'invited_by' => $invitedBy?->id,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addHours(config('estiba.invitation_ttl_hours', 24)),
        ]);

        return ['invitation' => $invitation, 'token' => $plainToken];
    }

    public static function findValidByToken(string $plainToken): ?self
    {
        $invitation = self::where('token_hash', hash('sha256', $plainToken))->first();

        return $invitation && $invitation->isValid() ? $invitation : null;
    }
}
