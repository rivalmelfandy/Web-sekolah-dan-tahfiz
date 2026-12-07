<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Periode extends Model
{
    protected $table = 'periodes';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'tahun_ajaran',
        'semester',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // ── Accessor ────────────────────────────────────────────────────────

    /**
     * Label lengkap periode, contoh: "TA 2026/2027 – Semester Ganjil".
     */
    public function getLabelAttribute(): string
    {
        return 'TA ' . $this->tahun_ajaran . ' – Semester ' . $this->semester;
    }

    // ── Scopes ──────────────────────────────────────────────────────────

    /**
     * Scope: hanya periode yang sedang aktif.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<self>  $query
     * @return \Illuminate\Database\Eloquent\Builder<self>
     */
    public function scopeAktif($query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('is_active', true);
    }

    // ── Helper statis ────────────────────────────────────────────────────

    /**
     * Ambil periode yang sedang aktif, atau null jika belum ada.
     */
    public static function aktif(): ?self
    {
        return static::where('is_active', true)->first();
    }

    // ── Relasi ───────────────────────────────────────────────────────────

    public function setoranHafalan(): HasMany
    {
        return $this->hasMany(SetoranHafalan::class, 'periode_id');
    }

    public function murajaah(): HasMany
    {
        return $this->hasMany(Murajaah::class, 'periode_id');
    }

    public function targetHafalan(): HasMany
    {
        return $this->hasMany(TargetHafalan::class, 'periode_id');
    }
}
