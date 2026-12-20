<?php

namespace App\Models;

use App\Services\PayrollCalculator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrCompany extends Model
{
    use HasFactory;

    protected $table = 'hr_companies';

    /** Folder (under public/) holding logos, signatures and seals */
    public const UPLOAD_DIR = 'assets/hr-companies';

    /** Letterhead designs used by the preview, PDF and Word output */
    public const LAYOUTS = [
        'classic'   => 'Classic — logo top-right, company details below',
        'logo_left' => 'Logo & details top-left with rule',
    ];

    public const DEFAULT_HEADER_FIELDS = [
        'logo',
        'company_name',
        'company_note',
        'cin',
        'gst',
        'office_address',
        'registered_address',
        'website',
        'email',
        'phone',
    ];

    public const HEADER_FIELDS = [
        'logo'               => 'Company logo',
        'company_name'       => 'Company name',
        'company_note'       => 'Additional company note',
        'cin'                => 'CIN',
        'gst'                => 'GST number',
        'office_address'     => 'Office address',
        'registered_address'=> 'Registered address',
        'website'            => 'Website',
        'email'              => 'Email',
        'phone'              => 'Phone',
    ];

    public const FOOTER_LAYOUTS = [
        'logo_left'  => 'Logo left, content right',
        'logo_right' => 'Content left, logo right',
    ];

    public const DEFAULT_FOOTER_FIELDS = [
        'logo',
        'website',
    ];

    public const FOOTER_FIELDS = [
        'logo'               => 'Company logo',
        'company_name'       => 'Company name',
        'company_note'       => 'Additional company note',
        'cin'                => 'CIN',
        'gst'                => 'GST number',
        'office_address'     => 'Office address',
        'registered_address' => 'Registered address',
        'website'            => 'Website',
        'email'              => 'Email',
        'phone'              => 'Phone',
    ];

    protected $fillable = [
        'name',
        'short_name',
        'logo_path',
        'signatory_name',
        'signatory_designation',
        'signature_path',
        'stamp_path',
        'registered_address',
        'office_address',
        'city',
        'cin',
        'gst',
        'website',
        'email',
        'phone',
        'footer_note',
        'brand_color',
        'letterhead_layout',
        'header_fields',
        'footer_layout',
        'footer_fields',
        'default_terms',
        'payroll_settings',
        'is_default',
        'status',
    ];

    protected $casts = [
        'is_default'       => 'boolean',
        'status'           => 'boolean',
        'payroll_settings' => 'array',
        'header_fields'    => 'array',
        'footer_fields'    => 'array',
    ];

    /** Salary calculator configured with this company's payroll settings */
    public function payroll(): PayrollCalculator
    {
        return new PayrollCalculator($this->payroll_settings);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function documents()
    {
        return $this->hasMany(HrDocument::class);
    }

    /** Public URL of an uploaded image field, or null if missing on disk */
    public function fileUrl(string $field): ?string
    {
        $file = $this->$field;
        if (!$file || !file_exists(public_path(self::UPLOAD_DIR . '/' . $file))) {
            return null;
        }
        return asset(self::UPLOAD_DIR . '/' . $file);
    }

    /** Company details selected for the document header (one entry per printed line). */
    public function letterheadLines(): array
    {
        $split = fn (?string $text) => array_filter(array_map('trim', preg_split('/\r?\n/', (string) $text)));
        $fields = $this->header_fields ?? self::DEFAULT_HEADER_FIELDS;
        $lines = [];

        foreach (self::DEFAULT_HEADER_FIELDS as $field) {
            if (!in_array($field, $fields, true) || $field === 'logo') {
                continue;
            }

            $value = match ($field) {
                'company_name' => $this->name,
                'company_note' => $this->footer_note,
                'cin' => $this->cin ? 'CIN: ' . $this->cin : null,
                'gst' => $this->gst ? 'GSTIN: ' . $this->gst : null,
                'office_address' => $this->office_address,
                'registered_address' => $this->registered_address
                    ? 'Regd. Office: ' . implode(', ', $split($this->registered_address))
                    : null,
                'website' => $this->website ? 'Website: ' . $this->website : null,
                'email' => $this->email ? 'E-mail: ' . $this->email : null,
                'phone' => $this->phone ? 'Phone: ' . $this->phone : null,
                default => null,
            };

            if ($field === 'office_address') {
                $lines = array_merge($lines, $split($value));
            } elseif ($value !== null && $value !== '') {
                $lines[] = $value;
            }
        }

        return $lines;
    }

    /** Company details selected for the document footer. */
    public function footerLines(): array
    {
        $split = fn (?string $text) => array_filter(array_map('trim', preg_split('/\r?\n/', (string) $text)));
        $fields = $this->footer_fields ?? self::DEFAULT_FOOTER_FIELDS;
        $lines = [];

        foreach (self::FOOTER_FIELDS as $field => $label) {
            if (!in_array($field, $fields, true) || $field === 'logo') {
                continue;
            }

            $value = match ($field) {
                'company_name' => $this->name,
                'company_note' => $this->footer_note,
                'cin' => $this->cin ? 'CIN: ' . $this->cin : null,
                'gst' => $this->gst ? 'GSTIN: ' . $this->gst : null,
                'office_address' => $this->office_address
                    ? implode(', ', $split($this->office_address))
                    : null,
                'registered_address' => $this->registered_address
                    ? 'Regd. Office: ' . implode(', ', $split($this->registered_address))
                    : null,
                'website' => $this->website,
                'email' => $this->email ? 'E-mail: ' . $this->email : null,
                'phone' => $this->phone ? 'Phone: ' . $this->phone : null,
                default => null,
            };

            if ($value !== null && $value !== '') {
                $lines[] = ['field' => $field, 'value' => $value];
            }
        }

        return $lines;
    }

    public function websiteUrl(): ?string
    {
        if (!$this->website) {
            return null;
        }

        return preg_match('/^https?:\/\//i', $this->website)
            ? $this->website
            : 'https://' . $this->website;
    }

    /** Absolute path of an uploaded image field (for PDF / Word export), or null if missing */
    public function filePath(string $field): ?string
    {
        $path = public_path(self::UPLOAD_DIR . '/' . $this->$field);
        return $this->$field && file_exists($path) ? $path : null;
    }

    /** Terms used for new offer letters: company's own, else the built-in template */
    public function termsTemplate(): string
    {
        return $this->default_terms ?: self::builtInTerms();
    }

    public static function builtInTerms(): string
    {
        return view('admin.hr-document.templates.default-terms')->render();
    }
}
