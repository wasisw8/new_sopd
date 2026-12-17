<?php

namespace App\Models;

use App\Services\SopdCache;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'admin';

    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';

    protected $guarded = ['id'];

    protected $hidden = ['password'];

    protected $casts = [
        'last_login' => 'datetime',
        'app' => 'integer',
    ];

    private ?array $cachedMenuCodes = null;
    private ?MenuModul $resolvedModul = null;
    private bool $modulLoaded = false;

    public function modul(): BelongsTo
    {
        return $this->belongsTo(MenuModul::class, 'id_modul', 'id_modul');
    }

    private function cachedModul(): ?MenuModul
    {
        if (! $this->modulLoaded) {
            $this->resolvedModul = $this->relationLoaded('modul')
                ? $this->getRelation('modul')
                : SopdCache::menuModul($this->id_modul);
            $this->modulLoaded = true;
        }

        return $this->resolvedModul;
    }

    /**
     * Verify password against both modern bcrypt hashes and legacy CI2 MD5 hashes.
     */
    public function verifyLegacyOrModernPassword(string $plain): bool
    {
        $stored = (string) ($this->password ?? '');
        if ($stored === '') {
            return false;
        }

        if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon2')) {
            return Hash::check($plain, $stored);
        }

        return hash_equals(strtolower($stored), md5($plain));
    }

    /**
     * Get permitted menu codes from menu_modul.menu pipe-delimited string.
     */
    public function permittedMenuCodes(): array
    {
        if ($this->cachedMenuCodes !== null) {
            return $this->cachedMenuCodes;
        }

        $modul = $this->cachedModul();
        if (! $modul || empty($modul->menu)) {
            return $this->cachedMenuCodes = [];
        }

        return $this->cachedMenuCodes = array_values(array_unique(array_filter(explode('|', $modul->menu))));
    }

    public function isSuperAdmin(): bool
    {
        if (in_array((string) $this->id_modul, ['1', '4'], true)) {
            return true;
        }

        $name = strtoupper((string) ($this->cachedModul()?->nm_modul ?? ''));
        return in_array($name, ['ADMIN', 'ADMINISTRATOR'], true);
    }

    public function hasMenuPermission(string $kode): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return in_array($kode, $this->permittedMenuCodes(), true);
    }
}
