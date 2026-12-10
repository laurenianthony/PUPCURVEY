<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'student_id',
        'email',
        'password',
        'program',
        'year_level',
        'role',
        'status',
        'wallet_balance',
        'is_demo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Cast specific columns to the appropriate types.
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'year_level' => 'integer',
            'wallet_balance' => 'integer',
            'last_login_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    // Restrict access to the admin panel to administrative roles only.
    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, ['super_admin', 'admin']);
    }

    // Get all surveys created by this user.
    public function surveys(): HasMany
    {
        return $this->hasMany(Survey::class);
    }

    // Get all survey responses submitted by this user.
    public function responses(): HasMany
    {
        return $this->hasMany(Response::class);
    }

    // Get all wallet transactions belonging to this user.
    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    // Get the professor profile associated with this user, if applicable.
    public function professor(): HasOne
    {
        return $this->hasOne(Professor::class);
    }
}
