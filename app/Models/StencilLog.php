<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StencilLog extends Model
{
    protected $fillable = ['user_id', 'user_name', 'aksi', 'stencil_id', 'stencil_no', 'ringkasan', 'perubahan'];

    protected function casts(): array
    {
        return ['perubahan' => 'array'];
    }

    /** Catat satu kejadian. Kalau pencatatan gagal, penyimpanan data utama tidak ikut gagal. */
    public static function catat(string $aksi, ?Stencil $stencil = null, ?array $perubahan = null, ?string $ringkasan = null): void
    {
        try {
            $user = auth()->user();
            static::create([
                'user_id' => $user?->id,
                'user_name' => $user ? trim($user->name.' ('.$user->username.')') : 'sistem',
                'aksi' => $aksi,
                'stencil_id' => $stencil?->id,
                'stencil_no' => $stencil?->stencil_no,
                'ringkasan' => $ringkasan,
                'perubahan' => $perubahan ?: null,
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
