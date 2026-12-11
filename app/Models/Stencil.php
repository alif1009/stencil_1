<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stencil extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'item', 'customer', 'model', 'label', 'ref', 'thk', 'date', 'rev', 'stencil_no', 'side',
        'result', 'discrepancy', 'verification_date', 'verify_by', 'acknowledge_by',
        'remark', 'remark_other',
    ];

    private const KOLOM_VERIFIKASI = ['result', 'discrepancy', 'verification_date', 'verify_by', 'acknowledge_by'];

    protected function casts(): array
    {
        return ['date' => 'date', 'verification_date' => 'date'];
    }

    /** REMARK untuk tampilan, contoh: "LAINNYA: MOUSE BIT" */
    protected function remarkText(): Attribute
    {
        return Attribute::get(
            fn () => $this->remark === 'LAINNYA' && $this->remark_other
                ? 'LAINNYA: '.$this->remark_other
                : $this->remark
        );
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(StencilVerification::class)->latest('id');
    }

    /** Catat otomatis setiap tambah, ubah, verifikasi, hapus, dan pulihkan. */
    protected static function booted(): void
    {
        static::created(fn (Stencil $s) => StencilLog::catat('tambah', $s));

        static::updated(function (Stencil $s) {
            $ubah = array_diff_key($s->getChanges(), array_flip(['updated_at', 'deleted_at']));
            if (! $ubah) {
                return;
            }

            $beda = [];
            foreach ($ubah as $kolom => $baru) {
                $beda[$kolom] = [
                    'dari' => self::rapikan($kolom, $s->getRawOriginal($kolom)),
                    'ke' => self::rapikan($kolom, $baru),
                ];
            }

            $hanyaVerifikasi = ! array_diff(array_keys($ubah), self::KOLOM_VERIFIKASI);
            StencilLog::catat($hanyaVerifikasi ? 'verifikasi' : 'ubah', $s, $beda);
        });

        static::deleted(fn (Stencil $s) => StencilLog::catat('hapus', $s));
        static::restored(fn (Stencil $s) => StencilLog::catat('pulihkan', $s));
    }

    private static function rapikan(string $kolom, $nilai): ?string
    {
        if ($nilai === null || $nilai === '') {
            return null;
        }

        return in_array($kolom, ['date', 'verification_date'], true) ? substr((string) $nilai, 0, 10) : (string) $nilai;
    }
}
