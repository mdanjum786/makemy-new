<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Pdf\CustomFpdi;

class PdfController extends Controller
{
    public function index()
    {
        return view('admin.pdf.index');
    }

    public function process(Request $request)
    {
        $request->validate([
            'pdf_file' => 'required|mimes:pdf|max:10000',
            'title' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'keywords' => 'nullable|string|max:255',
            'creator' => 'nullable|string|max:255',
            'creation_date' => 'nullable|date',
            'modification_date' => 'nullable|date',
        ]);

        try {
            $file = $request->file('pdf_file');
            // We need a physical path for setSourceFile usually, but uploaded file has one.
            $path = $file->getPathname();

            $pdf = new CustomFpdi();
            
            // Get the page count
            $pageCount = $pdf->setSourceFile($path);

            // Import all pages
            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $templateId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($templateId);
                
                // AddPage takes orientation (P/L) and size array. 
                // getTemplateSize returns width and height.
                $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
                
                $pdf->AddPage($orientation, [$size['width'], $size['height']]);
                $pdf->useTemplate($templateId);
            }

            if ($request->filled('title')) {
                $pdf->SetTitle($request->input('title'), true); 
            }
            if ($request->filled('author')) {
                $pdf->SetAuthor($request->input('author'), true);
            }
            if ($request->filled('subject')) {
                $pdf->SetSubject($request->input('subject'), true);
            }
            if ($request->filled('keywords')) {
                $pdf->SetKeywords($request->input('keywords'), true);
            }

            $creator = $request->filled('creator')
                ? $request->input('creator')
                : 'Admin Panel PDF Tool';
            $pdf->SetCreator($creator, true);

            if ($request->filled('creation_date')) {
                $creationTimestamp = strtotime($request->input('creation_date'));
                if ($creationTimestamp !== false) {
                    $pdf->setCustomCreationDate($creationTimestamp);
                }
            }

            if ($request->filled('modification_date')) {
                $modTimestamp = strtotime($request->input('modification_date'));
                if ($modTimestamp !== false) {
                    $pdf->setCustomModificationDate($modTimestamp);
                }
            }

            $content = $pdf->Output('S', 'modified_document.pdf');

            return response($content)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="modified_document.pdf"');

        } catch (\Exception $e) {
            return back()->with('error', 'Error processing PDF: ' . $e->getMessage());
        }
    }
}
