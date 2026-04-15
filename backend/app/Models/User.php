<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'loyalty_points',
        'total_spent',
        'is_admin',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',
            'loyalty_points'    => 'integer',
            'total_spent'       => 'decimal:2',
        ];
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function achievements(): BelongsToMany
    {
        return $this->belongsToMany(Achievement::class, 'user_achievements')
            ->using(UserAchievement::class)
            ->withPivot('unlocked_at')
            ->withTimestamps()
            ->orderByPivot('unlocked_at', 'desc');
    }

    public function currentBadge(): ?Badge
    {
        $achievementCount = $this->achievements()->count();

        return Badge::where('min_achievements', '<=', $achievementCount)
            ->orderByDesc('min_achievements')
            ->first();
    }

    public function addLoyaltyPoints(int $points): void
    {
        $this->increment('loyalty_points', $points);
    }

    public function getPurchasesCount(): int
    {
        return $this->purchases()->where('status', 'successful')->count();
    }
}
