<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasAvatar, HasName, MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use HasRoles;

    /**
     * Attributs modifiables en masse.
     *
     * Adapte cette liste à la structure de ta table `users`.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'agency_id',
        'is_active',
        'locale',
        'profile_photo_path',
    ];

    /**
     * Attributs cachés pour les tableaux / JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts d'attributs.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active'         => 'boolean',
    ];

	/**
     * Indique si l'utilisateur est Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    /**
     * Indique si l'utilisateur est Admin d'agence.
     */
    public function isAgencyAdmin(): bool
    {
        return $this->hasRole('agency_admin');
    }

	/**
     * Indique si l'utilisateur est un simple agent.
     */
    public function isAgent(): bool
    {
        return $this->hasRole('agent');
    }

    /**
     * Indique si l'utilisateur est comptable.
     */
    public function isAccountant(): bool
    {
        return $this->hasRole('accountant');
    }
	
	/**
     * Indique si l'utilisateur est auditeur.
     */
    public function isAuditor(): bool
    {
        return $this->hasRole('auditor');
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Filament : Nom & Avatar
    |--------------------------------------------------------------------------
    */

    /**
     * Nom affiché dans Filament (header, menu utilisateur, etc.).
     */
    public function getFilamentName(): string
    {
        return $this->name ?? $this->email;
    }

    /**
     * URL de l'avatar utilisée par Filament.
     */
    public function getFilamentAvatarUrl(): ?string
	{
		if (! empty($this->profile_photo_path)) {
			// On garantit que le chemin commence par "avatars/"
			$path = $this->profile_photo_path;

			if (! str_starts_with($path, 'avatars/')) {
				$path = 'avatars/' . ltrim($path, '/');
			}

			return Storage::disk('public')->url($path);
		}

		// Avatar par défaut (UI Avatars)
		$name = $this->name ?: $this->email;

		return 'https://ui-avatars.com/api/?name='
			. urlencode($name)
			. '&color=FFFFFF&background=0F766E';
	}

    /**
     * Accessor Eloquent pour `profile_photo_url`.
     *
     * Utilisation : $user->profile_photo_url
     */
    protected function profilePhotoUrl(): Attribute
	{
		return Attribute::make(
			get: fn () => $this->getFilamentAvatarUrl(),
		);
	}

    /*
    |--------------------------------------------------------------------------
    | Filament : Accès au panel
    |--------------------------------------------------------------------------
    */

    /**
     * Détermine si l'utilisateur peut accéder au panel Filament "admin".
     */
    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        // Tu peux raffiner cette condition selon tes rôles.
        // Exemple : super_admin + utilisateurs actifs.
        if (! $this->is_active) {
            return false;
        }

        return $this->hasAnyRole([
            'super_admin',
            'agency_admin',
            'agent',
            'accountant',
            'auditor',
        ]);
    }
	
	/**
	 * Accessor classique pour compatibilité.
	 */
	public function getProfilePhotoUrlAttribute(): string
	{
		return $this->getFilamentAvatarUrl() ?? '';
	}

    /*
    |--------------------------------------------------------------------------
    | Méthode utilitaire pour logger les activités (optionnel)
    |--------------------------------------------------------------------------
    */

    public function logActivity(
        string $action,
        ?string $targetType = null,
        ?int $targetId = null,
        ?array $changes = null
    ): void {
        ActivityLog::create([
            'user_id'     => $this->id,
            'agency_id'   => $this->agency_id,
            'action'      => $action,
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
            'url'         => request()->url(),
            'method'      => request()->method(),
            'target_type' => $targetType,
            'target_id'   => $targetId,
            'changes'     => $changes ? json_encode($changes) : null,
        ]);
    }
}
