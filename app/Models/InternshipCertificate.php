<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternshipCertificate extends Model
{
    use HasFactory;

    protected $table = 'internship_certificates';

    protected $fillable = [
        'enrollment_id',
        'user_id',
        'internship_program_id',
        'certificate_number',
        'issued_by_company',
        'issued_by_name',
        'issued_by_designation',
        'logo_path',
        'signature_path',
        'issue_date',
        'is_published',
        'certificate_file',
    ];

    protected $casts = [
        'issue_date'    => 'date',
        'is_published'  => 'boolean',
    ];

    public function enrollment()
    {
        return $this->belongsTo(InternshipEnrollment::class, 'enrollment_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
    {
        return $this->belongsTo(InternshipProgram::class, 'internship_program_id');
    }

    // Generate a unique certificate number
    public static function generateCertificateNumber(): string
    {
        $year  = date('Y');
        $last  = static::whereYear('created_at', $year)->max('id') ?? 0;
        return 'CERT-' . $year . '-' . str_pad($last + 1, 5, '0', STR_PAD_LEFT);
    }
}
