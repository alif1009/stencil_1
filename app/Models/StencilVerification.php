<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StencilVerification extends Model
{
    protected $fillable = ['stencil_id', 'result', 'discrepancy', 'verification_date', 'verify_by', 'acknowledge_by', 'dicatat_oleh'];

    protected function casts(): array
    {
        return ['verification_date' => 'date'];
    }
}
