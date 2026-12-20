<?php

namespace App\Services;

use App\Models\HrDocument;
use Carbon\Carbon;

/**
 * Fills company document templates: {text placeholders} become escaped values,
 * {block placeholders} become rendered parts (tables, signature, page break).
 */
class HrTemplateRenderer
{
    /** Block placeholders => print view, per document type ('*' = all types) */
    private const BLOCKS = [
        '*' => [
            'signature'  => 'admin.hr-document.print._signature',
            'page_break' => 'admin.hr-document.print._pagebreak',
        ],
        'offer_letter' => [
            'annexure'      => 'admin.hr-document.print.blocks.annexure',
            'agreement'     => 'admin.hr-document.print.blocks.agreement',
            'acceptance'    => 'admin.hr-document.print.blocks.acceptance',
            'employee_sign' => 'admin.hr-document.print.blocks.employee_acceptance_line',
        ],
        'salary_structure' => [
            'salary_structure_table' => 'admin.hr-document.print.blocks.salary_structure_table',
        ],
        'salary_slip' => [
            'payslip_table' => 'admin.hr-document.print.blocks.payslip',
        ],
    ];

    /**
     * Placeholder reference shown in the template editor: [group => [placeholder => description]].
     */
    public static function catalog(string $type): array
    {
        $common = [
            'employee_name' => 'Employee full name', 'first_name' => 'First name', 'salutation' => 'Mr./Ms. (experience letters)',
            'employee_code' => 'Employee code', 'employee_address' => 'Employee address (multi-line)',
            'employee_email' => 'Employee email', 'employee_phone' => 'Employee phone', 'father_name' => "Father's name",
            'designation' => 'Designation', 'department' => 'Department', 'role' => 'Designation-Department',
            'title' => 'Document title', 'reference_no' => 'Reference no.',
            'issue_date' => 'Issue date (October 01, 2026)', 'issue_date_short' => 'Issue date (01-10-2026)',
            'place' => 'Place / city', 'signatory_name' => 'Signatory name', 'signatory_designation' => 'Signatory designation',
            'company_name' => 'Company legal name', 'company_short_name' => 'Company short name',
            'company_address' => 'Company office address', 'company_registered_address' => 'Registered office',
            'company_cin' => 'CIN', 'company_gst' => 'GSTIN', 'company_website' => 'Website',
            'company_email' => 'Company email', 'company_phone' => 'Company phone', 'company_city' => 'Company city',
        ];

        $byType = [
            'offer_letter' => [
                'joining_date' => 'Joining date (November 01, 2026)', 'joining_date_short' => 'Joining date (01-11-2026)',
                'place_of_work' => 'Place of work', 'reporting_to' => 'Reporting to',
                'probation_months' => 'Probation months', 'probation_notice_days' => 'Notice days in probation',
                'notice_period_days' => 'Notice period days', 'working_hours' => 'Working hours',
                'retirement_age' => 'Retirement age', 'non_compete_months' => 'Non-compete months',
                'annual_ctc' => 'Annual CTC (277,176)', 'annual_ctc_words' => 'Annual CTC in words',
                'monthly_ctc' => 'Monthly CTC',
            ],
            'experience_letter' => [
                'joining_date' => 'Joining date (October 07, 2019)', 'joining_date_short' => 'Joining date (07-10-2019)',
                'relieving_date' => 'Last working day (July 07, 2022)', 'relieving_date_short' => 'Last working day (07-07-2022)',
                'resignation_date' => 'Resignation date', 'resignation_date_short' => 'Resignation date (dd-mm-yyyy)',
                'closing_remark' => 'Closing remark', 'wishes' => 'Wishes line', 'additional_text' => 'Additional paragraph',
            ],
            'salary_structure' => [
                'ctc_month' => 'CTC per month', 'annual_ctc' => 'Annual CTC', 'annual_ctc_words' => 'Annual CTC in words',
                'gross_month' => 'Gross per month', 'take_home_month' => 'Take-home per month',
                'client' => 'Client', 'effective_date' => 'Effective from',
            ],
            'salary_slip' => [
                'month_name' => 'Salary month (October 2026)', 'net_pay' => 'Net pay', 'net_pay_words' => 'Net pay in words',
                'gross_earned' => 'Gross earned', 'total_deductions' => 'Total deductions',
                'days_in_month' => 'Days in month', 'lop_days' => 'LOP days', 'paid_days' => 'Paid days',
                'pay_date' => 'Pay date', 'payment_mode' => 'Payment mode', 'pan_no' => 'PAN', 'uan_no' => 'UAN',
                'bank_name' => 'Bank', 'bank_account_no' => 'Account no.',
            ],
        ];

        $blockHelp = [
            'signature' => 'Signature block (For Company, signature image, name, designation)',
            'page_break' => 'Start a new page',
            'annexure' => 'Annexure I salary tables', 'agreement' => 'Employment Agreement text (set on the document)',
            'acceptance' => 'Acceptance confirmation page text', 'employee_sign' => '"I agree to accept…" with signature lines',
            'salary_structure_table' => 'Full CTC breakup table', 'payslip_table' => 'Employee details + earnings / deductions + net pay',
        ];
        $blocks = array_intersect_key($blockHelp, (self::BLOCKS['*'] + (self::BLOCKS[$type] ?? [])));

        return [
            'Employee & document' => array_slice($common, 0, 18),
            'Company'             => array_slice($common, 18),
            'This document type'  => $byType[$type] ?? [],
            'Blocks (put on their own line)' => $blocks,
        ];
    }

    /** Render a full template body for a document */
    public function render(HrDocument $document, string $body, array $viewData): string
    {
        $blocks = (self::BLOCKS['*'] + (self::BLOCKS[$document->type] ?? []));

        // A block placeholder alone in a paragraph replaces the whole paragraph (tables can't sit inside <p>)
        $body = preg_replace_callback('#<p[^>]*>\s*(?:<br\s*/?>\s*)*\{(' . implode('|', array_keys($blocks)) . ')\}\s*(?:<br\s*/?>\s*)*</p>#i',
            fn ($m) => '{' . $m[1] . '}', $body);

        $body = $this->optionalSegments($document, $body);

        $map = [];
        foreach ($blocks as $key => $view) {
            if (str_contains($body, '{' . $key . '}')) {
                $map['{' . $key . '}'] = view($view, $viewData)->render();
            }
        }

        return strtr($body, $map + $this->scalarMap($document));
    }

    /** Fill only text placeholders (used for the agreement terms) */
    public function fillText(HrDocument $document, ?string $text): string
    {
        return strtr($this->optionalSegments($document, (string) $text), $this->scalarMap($document));
    }

    /**
     * [[ ... ]] marks optional text: it is kept (without the brackets) only when every
     * placeholder inside has a value, e.g. "[[Emp Code: {employee_code}<br>]]".
     */
    private function optionalSegments(HrDocument $document, string $body): string
    {
        if (!str_contains($body, '[[')) return $body;
        $values = $this->values($document);

        return preg_replace_callback('/\[\[(.*?)\]\]/s', function ($m) use ($values) {
            preg_match_all('/\{([a-z_]+)\}/', $m[1], $keys);
            foreach ($keys[1] as $key) {
                if (array_key_exists($key, $values) && trim((string) $values[$key]) === '') return '';
            }
            return $m[1];
        }, $body);
    }

    /** {placeholder} => escaped HTML value */
    public function scalarMap(HrDocument $document): array
    {
        $values = array_map(
            fn ($v) => nl2br(e((string) $v), false),
            $this->values($document)
        );

        $map = [];
        foreach ($values as $key => $value) $map['{' . $key . '}'] = $value;
        return $map;
    }

    /** Raw (unescaped) values for every placeholder */
    public function values(HrDocument $document): array
    {
        $c   = $document->company;
        $d   = fn ($key, $default = '') => $document->field($key, $default);
        $H   = HrDocument::class;
        $long  = fn ($date) => $H::formatDate($date, 'F d, Y');
        $short = fn ($date) => $H::formatDate($date, 'd-m-Y');
        $money = fn ($v) => $H::money($v);

        $designation = (string) $d('designation');
        $department  = (string) $d('department');

        $values = [
            'employee_name'    => $document->employee_name,
            'first_name'       => explode(' ', trim((string) $document->employee_name))[0] ?? '',
            'salutation'       => $d('salutation'),
            'employee_code'    => $d('employee_code'),
            'employee_address' => $d('address'),
            'employee_email'   => $d('email'),
            'employee_phone'   => $d('phone'),
            'father_name'      => $d('father_name'),
            'designation'      => $designation,
            'department'       => $department,
            'role'             => trim($designation . ($department ? '-' . $department : '')),
            'title'            => $document->title,
            'reference_no'     => $document->reference_no,
            'issue_date'       => $document->issue_date ? $document->issue_date->format('F d, Y') : '',
            'issue_date_short' => $document->issue_date ? $document->issue_date->format('d-m-Y') : '',
            'place'            => $d('place', $c->city),
            'signatory_name'   => $d('signatory_name', $c->signatory_name),
            'signatory_designation' => $d('signatory_designation', $c->signatory_designation),

            'company_name'       => $c->name,
            'company_short_name' => $c->short_name ?: $c->name,
            'company_address'    => $c->office_address,
            'company_registered_address' => $c->registered_address,
            'company_cin'      => $c->cin,
            'company_gst'      => $c->gst,
            'company_website'  => $c->website,
            'company_email'    => $c->email,
            'company_phone'    => $c->phone,
            'company_city'     => $c->city,

            'joining_date'           => $long($d('joining_date')),
            'joining_date_short'     => $short($d('joining_date')),
            'relieving_date'         => $long($d('relieving_date')),
            'relieving_date_short'   => $short($d('relieving_date')),
            'resignation_date'       => $long($d('resignation_date')),
            'resignation_date_short' => $short($d('resignation_date')),
            'closing_remark'  => $d('closing_remark'),
            'wishes'          => $d('wishes'),
            'additional_text' => $d('additional_text'),

            'place_of_work'         => $d('place_of_work'),
            'reporting_to'          => $d('reporting_to', 'the respective Supervisor or Manager'),
            'probation_months'      => $d('probation_months'),
            'probation_notice_days' => $d('probation_notice_days'),
            'notice_period_days'    => $d('notice_period_days'),
            'working_hours'         => $d('working_hours'),
            'retirement_age'        => $d('retirement_age', '60'),
            'non_compete_months'    => $d('non_compete_months', '12'),

            'client'         => $d('client'),
            'effective_date' => $long($d('joining_date')),
            'payment_mode'   => $d('payment_mode'),
            'pay_date'       => $long($d('pay_date')),
            'pan_no'         => strtoupper((string) $d('pan_no')),
            'uan_no'         => $d('uan_no'),
            'bank_name'      => $d('bank_name'),
            'bank_account_no'=> $d('bank_account_no'),
        ];

        // Money values depend on the document type
        if ($document->type === 'offer_letter') {
            $ctc = $document->annualCtc();
            $values += ['annual_ctc' => $money($ctc), 'annual_ctc_words' => $H::amountInWords($ctc), 'monthly_ctc' => $money($ctc / 12)];
        } elseif ($document->type === 'salary_structure') {
            $s = $document->salaryBreakup();
            $values += [
                'ctc_month' => $money($s['ctc_month']), 'annual_ctc' => $money($s['ctc_month'] * 12),
                'annual_ctc_words' => $H::amountInWords($s['ctc_month'] * 12),
                'gross_month' => $money($s['gross']), 'take_home_month' => $money($s['take_home']),
            ];
        } elseif ($document->type === 'salary_slip') {
            $s = $document->slip();
            $num = fn ($v) => rtrim(rtrim(number_format((float) $v, 1), '0'), '.');
            $values += [
                'month_name' => Carbon::parse($s['month'] . '-01')->format('F Y'),
                'net_pay' => $money($s['net_pay']), 'net_pay_words' => $H::amountInWords($s['net_pay']),
                'gross_earned' => $money($s['gross_earned']), 'total_deductions' => $money($s['total_deductions']),
                'days_in_month' => $num($s['total_days']), 'lop_days' => $num($s['lop_days']), 'paid_days' => $num($s['paid_days']),
            ];
        }

        return array_map(fn ($v) => $v ?? '', $values);
    }
}
