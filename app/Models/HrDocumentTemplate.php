<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Company-specific wording for an HR document type (offer letter, experience letter, ...).
 * The body is HTML with {placeholders}; see App\Services\HrTemplateRenderer.
 */
class HrDocumentTemplate extends Model
{
    use HasFactory;

    protected $table = 'hr_document_templates';

    protected $fillable = ['hr_company_id', 'type', 'name', 'body', 'is_default'];

    protected $casts = ['is_default' => 'boolean'];

    /** Ready-made starting texts per type: key => [name, view] */
    public const STARTERS = [
        'offer_letter' => [
            'standard' => 'Appointment Letter (with Annexure, Agreement & Acceptance)',
            'numbered' => 'Offer & Appointment Letter (numbered clauses)',
        ],
        'experience_letter' => [
            'experience_relieving' => 'Experience & Relieving Letter',
            'experience'           => 'Experience Certificate',
            'relieving'            => 'Relieving Letter',
        ],
        'salary_structure' => [
            'standard' => 'Salary Structure',
        ],
        'salary_slip' => [
            'standard' => 'Payslip',
        ],
    ];

    public function company()
    {
        return $this->belongsTo(HrCompany::class, 'hr_company_id');
    }

    public function typeLabel(): string
    {
        return HrDocument::TYPES[$this->type] ?? $this->type;
    }

    public static function starterBody(string $type, string $key): ?string
    {
        if (!isset(self::STARTERS[$type][$key])) return null;
        return view("admin.hr-template.starters.{$type}-{$key}")->render();
    }

    /** All starters for a type: [key => ['name' => ..., 'body' => ...]] */
    public static function starters(string $type): array
    {
        $out = [];
        foreach (self::STARTERS[$type] ?? [] as $key => $name) {
            $out[$key] = ['name' => $name, 'body' => self::starterBody($type, $key)];
        }
        return $out;
    }
}
