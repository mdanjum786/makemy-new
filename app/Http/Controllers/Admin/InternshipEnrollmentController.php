<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternshipEnrollment;
use App\Models\InternshipCertificate;
use App\Models\InternshipProgram;
use App\Models\CertificateCompany;
use App\Models\Config;
use App\Mail\CertificateMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class InternshipEnrollmentController extends Controller
{
    /** List all enrollments */
    public function index(Request $request)
    {
        $query = InternshipEnrollment::with(['user', 'program'])->latest();

        if ($request->filled('program_id')) {
            $query->where('internship_program_id', $request->program_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $enrollments = $query->paginate(20);
        $programs    = InternshipProgram::active()->ordered()->get();

        return view('admin.internship-enrollment.index', compact('enrollments', 'programs'));
    }

    /** View single enrollment */
    public function show($id)
    {
        $enrollment = InternshipEnrollment::with(['user', 'program', 'enquiry', 'certificate'])->findOrFail($id);
        $companies  = CertificateCompany::active()->orderByDesc('is_default')->orderBy('name')->get();
        return view('admin.internship-enrollment.show', compact('enrollment', 'companies'));
    }

    /** Update enrollment status / notes */
    public function update(Request $request, $id)
    {
        $enrollment = InternshipEnrollment::findOrFail($id);

        $enrollment->status      = $request->status ?? $enrollment->status;
        $enrollment->start_date  = $request->start_date ?? $enrollment->start_date;
        $enrollment->end_date    = $request->end_date ?? $enrollment->end_date;
        $enrollment->admin_notes = $request->admin_notes ?? $enrollment->admin_notes;

        if ($request->status === 'completed' && !$enrollment->completed_at) {
            $enrollment->completed_at = now();
        }

        $enrollment->save();

        return redirect()->route('admin.internship-enrollment.show', $id)
            ->with('success', 'Enrollment updated successfully.');
    }

    /**
     * Generate / save certificate from a chosen company.
     * Creates the HTML certificate and stores it as a static HTML file so it
     * can be re-rendered / downloaded without hitting the DB again.
     */
    public function generateCertificate(Request $request, $enrollmentId)
    {
        $enrollment = InternshipEnrollment::with(['user', 'program'])->findOrFail($enrollmentId);

        if (!$enrollment->isCompleted()) {
            return back()->with('error', 'Enrollment must be marked as completed before generating a certificate.');
        }

        $request->validate([
            'company_id' => 'required|exists:certificate_companies,id',
            'issue_date' => 'required|date',
        ]);

        $company = CertificateCompany::findOrFail($request->company_id);
        $cert    = $enrollment->certificate ?? new InternshipCertificate();

        if (!$cert->certificate_number) {
            $cert->certificate_number = InternshipCertificate::generateCertificateNumber();
        }

        $cert->enrollment_id          = $enrollment->id;
        $cert->user_id                = $enrollment->user_id;
        $cert->internship_program_id  = $enrollment->internship_program_id;
        $cert->issued_by_company      = $company->name;
        $cert->issued_by_name         = $company->signatory_name;
        $cert->issued_by_designation  = $company->signatory_designation;
        $cert->logo_path              = $company->logo_path;
        $cert->signature_path         = $company->signature_path;
        $cert->issue_date             = $request->issue_date;
        $cert->save();

        // Render and store the HTML certificate file
        $this->renderCertificateFile($cert, $enrollment);

        return redirect()->route('admin.internship-enrollment.show', $enrollmentId)
            ->with('success', 'Certificate generated. Publish it to make it visible to the user.');
    }

    /** Toggle certificate published state */
    public function publishCertificate(Request $request, $enrollmentId)
    {
        $enrollment  = InternshipEnrollment::with(['user', 'program'])->findOrFail($enrollmentId);
        $certificate = $enrollment->certificate;

        if (!$certificate) {
            return back()->with('error', 'No certificate found. Please generate one first.');
        }

        $certificate->is_published = !$certificate->is_published;
        $certificate->save();

        $msg = $certificate->is_published
            ? 'Certificate published. The user can now download it.'
            : 'Certificate unpublished.';

        return back()->with('success', $msg);
    }

    /** Admin download: stream the generated HTML cert file */
    public function downloadCertificate($enrollmentId)
    {
        $enrollment  = InternshipEnrollment::with(['certificate', 'user', 'program'])->findOrFail($enrollmentId);
        $certificate = $enrollment->certificate;

        if (!$certificate) {
            return back()->with('error', 'No certificate generated yet.');
        }

        // Re-render fresh if file is missing
        $this->renderCertificateFile($certificate, $enrollment);

        $path = public_path('assets/certificates/' . $certificate->certificate_file);

        return response()->download(
            $path,
            'Certificate-' . $certificate->certificate_number . '.html',
            ['Content-Type' => 'text/html']
        );
    }

    /**
     * Send certificate to the user by email and optionally publish it.
     */
    public function emailCertificate(Request $request, $enrollmentId)
    {
        $enrollment  = InternshipEnrollment::with(['certificate', 'user', 'program'])->findOrFail($enrollmentId);
        $certificate = $enrollment->certificate;

        if (!$certificate) {
            return back()->with('error', 'No certificate generated yet.');
        }

        // Ensure file exists
        $this->renderCertificateFile($certificate, $enrollment);

        // Publish automatically when emailing
        if (!$certificate->is_published) {
            $certificate->is_published = true;
            $certificate->save();
        }

        try {
            Mail::to($enrollment->user->email)
                ->send(new CertificateMail($certificate, $enrollment));

            return back()->with('success', 'Certificate emailed to ' . $enrollment->user->email . ' and published.');
        } catch (\Exception $e) {
            \Log::error('Certificate email error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }

    // ── Helpers ──────────────────────────────────────────────────────

    /**
     * Render the certificate as a self-contained HTML file on disk.
     * This file is used for both admin download and user download.
     */
    private function renderCertificateFile(InternshipCertificate $cert, InternshipEnrollment $enrollment): void
    {
        $dir = public_path('assets/certificates');
        if (!file_exists($dir)) mkdir($dir, 0755, true);

        $filename = 'cert-' . $cert->id . '-' . $enrollment->id . '.html';
        $cert->certificate_file = $filename;
        $cert->saveQuietly();

        $html = $this->buildCertificateHtml($cert, $enrollment);
        file_put_contents($dir . '/' . $filename, $html);
    }

    /**
     * Build a fully self-contained, printable HTML certificate string.
     * Images are embedded as base64 so the file is portable.
     */
    private function buildCertificateHtml(InternshipCertificate $cert, InternshipEnrollment $enrollment): string
    {
        $dir         = public_path('assets/certificates/');
        $logoB64     = $this->imgToBase64($dir . ($cert->logo_path ?? ''));
        $sigB64      = $this->imgToBase64($dir . ($cert->signature_path ?? ''));
        $studentName = htmlspecialchars($enrollment->user->name ?? '');
        $program     = htmlspecialchars($enrollment->program->title ?? '');
        $company     = htmlspecialchars($cert->issued_by_company ?? '');
        $sigName     = htmlspecialchars($cert->issued_by_name ?? '');
        $sigDesig    = htmlspecialchars($cert->issued_by_designation ?? '');
        $certNo      = htmlspecialchars($cert->certificate_number);
        $issueDate   = $cert->issue_date ? $cert->issue_date->format('d F Y') : date('d F Y');
        $startDate   = $enrollment->start_date ? $enrollment->start_date->format('d M Y') : '';
        $endDate     = $enrollment->end_date   ? $enrollment->end_date->format('d M Y')   : '';

        $logoTag      = $logoB64 ? '<img src="' . $logoB64 . '" style="max-height:70px;object-fit:contain;" alt="Logo">' : '';
        $sigImgTag    = $sigB64  ? '<img src="' . $sigB64  . '" style="height:55px;object-fit:contain;display:block;margin:0 auto 6px;" alt="Signature">' : '';
        $durationHtml = ($startDate && $endDate) ? "<p style='color:#888;font-size:.9rem;margin-top:6px;'>Duration: {$startDate} – {$endDate}</p>" : '';
        $desigHtml    = $sigDesig ? "<br><small style='color:#666;'>{$sigDesig}</small>" : '';

        return '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Certificate - ' . $certNo . '</title>
<style>
  @media print { .no-print { display:none!important; } }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:"Georgia",serif; background:#f4f4f4; display:flex; flex-direction:column; align-items:center; padding:30px 15px; }
  .cert { background:#fff; width:900px; max-width:100%; border:8px solid #37856f; border-radius:6px; padding:60px 70px; position:relative; }
  .cert::before { content:""; position:absolute; inset:14px; border:2px solid #ff6b35; border-radius:3px; pointer-events:none; }
  .logo-wrap { text-align:center; margin-bottom:22px; }
  .cert-title { font-size:3rem; font-weight:700; color:#333; text-align:center; letter-spacing:4px; }
  .cert-sub { text-align:center; font-size:.95rem; color:#666; letter-spacing:2px; text-transform:uppercase; margin:6px 0 36px; }
  .cert-body { text-align:center; font-size:1.05rem; color:#444; line-height:1.9; }
  .student { font-size:2.4rem; font-weight:700; color:#37856f; border-bottom:2px solid #ff6b35; display:inline-block; padding:0 24px; margin:12px 0; font-style:italic; }
  .prog { font-size:1.4rem; font-weight:600; color:#ff6b35; margin:8px 0; }
  .cert-footer { display:flex; justify-content:space-between; align-items:flex-end; margin-top:55px; }
  .sig-block { text-align:center; }
  .sig-line { width:160px; border-top:2px solid #333; margin:4px auto; }
  .cert-no { position:absolute; bottom:20px; right:26px; font-size:.72rem; color:#aaa; }
  .stamp { width:110px; height:110px; border-radius:50%; border:2px dashed #37856f; display:flex; align-items:center; justify-content:center; text-align:center; font-size:.65rem; color:#37856f; font-weight:700; line-height:1.3; }
  .print-btn { margin:22px 0 0; padding:10px 28px; background:#37856f; color:#fff; border:none; border-radius:8px; font-size:1rem; cursor:pointer; }
</style>
</head>
<body>
<button class="print-btn no-print" onclick="window.print()">Print / Save as PDF</button>
<div class="cert">
  <div class="logo-wrap">' . $logoTag . '</div>
  <div class="cert-title">Certificate</div>
  <div class="cert-sub">of Completion</div>
  <div class="cert-body">
    <p>This is to certify that</p>
    <div class="student">' . $studentName . '</div>
    <p style="margin-top:16px;">has successfully completed the internship programme</p>
    <div class="prog">' . $program . '</div>
    <p>at <strong>' . $company . '</strong></p>
    ' . $durationHtml . '
  </div>
  <div class="cert-footer">
    <div class="sig-block">
      <p style="font-size:.85rem;color:#666;">' . $issueDate . '</p>
      <div class="sig-line" style="margin-top:6px;"></div>
      <small style="color:#666;">Date of Issue</small>
    </div>
    <div class="stamp">VERIFIED<br>' . $certNo . '</div>
    <div class="sig-block">
      ' . $sigImgTag . '
      <div class="sig-line"></div>
      <strong style="font-size:.9rem;">' . $sigName . '</strong>
      ' . $desigHtml . '
      <br><small style="color:#666;">' . $company . '</small>
    </div>
  </div>
  <div class="cert-no">Cert. No: ' . $certNo . '</div>
</div>
</body>
</html>';
    }

    private function imgToBase64(string $path): string
    {
        if (!$path || !file_exists($path)) return '';
        $mime = mime_content_type($path) ?: 'image/png';
        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }
}
