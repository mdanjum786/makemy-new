<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CertificateCompany extends Model
{
    use HasFactory;

    protected $table = 'certificate_companies';

    protected $fillable = [
        'name',
        'logo_path',
        'signatory_name',
        'signatory_designation',
        'signature_path',
        'is_default',
        'status',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'status'     => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
