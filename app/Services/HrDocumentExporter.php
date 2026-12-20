<?php

namespace App\Services;

use App\Models\HrCompany;
use App\Models\HrDocument;
use Carbon\CarbonInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use DOMDocument;
use DOMElement;
use DOMXPath;
use PhpOffice\PhpWord\Element\Header;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\Shared\Html;

/**
 * Turns an HR document into a downloadable PDF (dompdf) or Word .docx (PhpWord).
 * Both files carry the same properties: Title, Author, Subject, Company, Created and Modified.
 */
class HrDocumentExporter
{
    /** Marker emitted by print partials between pages (see print/_pagebreak) */
    public const PAGE_BREAK = '<!--PAGEBREAK-->';

    /**
     * Variables shared by the preview, PDF and Word renderings.
     * Images are URLs on screen and absolute file paths for PDF / Word.
     */
    public function viewData(HrDocument $document, string $mode = 'screen'): array
    {
        $company = $document->company;
        $image   = fn (string $field) => $mode === 'screen' ? $company->fileUrl($field) : $company->filePath($field);

        $data = [
            'document'     => $document,
            'company'      => $company,
            'mode'         => $mode,
            'color'        => $company->brand_color ?: '#1f3c88',
            'sigName'      => $document->field('signatory_name', $company->signatory_name),
            'sigDesig'     => $document->field('signatory_designation', $company->signatory_designation),
            'place'        => $document->field('place', $company->city),
            'logoUrl'      => $image('logo_path'),
            'sigUrl'       => $document->field('show_signature', '1') === '1' ? $image('signature_path') : null,
            'stampUrl'     => $document->field('show_stamp', '0') === '1' ? $image('stamp_path') : null,
            'confidential' => $document->field('show_confidential', '1') === '1',
            'logoVisible'  => in_array('logo', $company->header_fields ?? HrCompany::DEFAULT_HEADER_FIELDS, true),
            'footerLogoVisible' => in_array('logo', $company->footer_fields ?? HrCompany::DEFAULT_FOOTER_FIELDS, true),
            'footerLayout' => array_key_exists($company->footer_layout ?? 'logo_left', HrCompany::FOOTER_LAYOUTS)
                ? ($company->footer_layout ?? 'logo_left')
                : 'logo_left',
            'footerLines'  => $company->footerLines(),
            'watermarkEnabled' => $mode === 'pdf' && $document->field('show_watermark', '0') === '1',
            'watermarkText' => $company->name,
            'watermarkStyle' => array_key_exists(
                $document->field('show_watermark_style', 'diagonal'),
                HrDocument::WATERMARK_STYLES
            ) ? $document->field('show_watermark_style', 'diagonal') : 'diagonal',
            'meta'         => $this->metadata($document),
            'layout'       => $layout = $this->layout($document),
            'headLines'    => $company->letterheadLines(),
            'footerUrl'    => $company->websiteUrl(),
        ];

        // Company template text (if the document uses one) replaces the built-in wording
        $body = trim((string) $document->field('template_body', ''));
        $data['templateHtml'] = $body !== '' && trim(strip_tags($body, '<img><table>')) !== ''
            ? app(HrTemplateRenderer::class)->render($document, $body, $data)
            : null;

        return $data;
    }

    /** Letterhead design: per-document override, else the company's choice */
    public function layout(HrDocument $document): string
    {
        $layout = $document->field('letterhead') ?: ($document->company->letterhead_layout ?? 'classic');
        return array_key_exists($layout, \App\Models\HrCompany::LAYOUTS) ? $layout : 'classic';
    }

    /** File properties written into both PDF and Word files */
    public function metadata(HrDocument $document): array
    {
        $company = $document->company;

        return [
            'title'    => $document->title . ' - ' . $document->employee_name,
            'author'   => $document->author ?: ($company->signatory_name ?: $company->name),
            'subject'  => $document->typeLabel(),
            'keywords' => trim(implode(', ', array_filter([$document->reference_no, $document->employee_name, $company->name]))),
            'company'  => $company->name,
            'created'  => $document->created_at ?? now(),
            'modified' => $document->updated_at ?? now(),
        ];
    }

    public function filename(HrDocument $document, string $extension): string
    {
        $base = Str::slug($document->title . ' ' . $document->employee_name . ' ' . ($document->reference_no ?? ''), '-');
        return ($base ?: 'hr-document') . '.' . $extension;
    }

    // ── PDF ───────────────────────────────────────────────────────────

    public function pdf(HrDocument $document): string
    {
        $html = view('admin.hr-document.print', $this->viewData($document, 'pdf'))->render();

        $options = new Options();
        $options->setChroot([public_path()]);
        $options->setIsRemoteEnabled(false);
        $options->setDefaultFont('DejaVu Serif');
        $options->setDefaultPaperSize('a4');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $meta = $this->metadata($document);
        $dompdf->addInfo('Title', $meta['title']);
        $dompdf->addInfo('Author', $meta['author']);
        $dompdf->addInfo('Subject', $meta['subject']);
        $dompdf->addInfo('Keywords', $meta['keywords']);
        $dompdf->addInfo('Creator', $meta['company']);
        $dompdf->addInfo('CreationDate', $this->pdfDate($meta['created']));
        $dompdf->addInfo('ModDate', $this->pdfDate($meta['modified']));

        return $dompdf->output();
    }

    /** PDF date string, e.g. D:20261020143000+05'30' */
    private function pdfDate(CarbonInterface $date): string
    {
        $date = $date->copy()->setTimezone(config('app.timezone'));
        $offset = $date->format('O'); // +0530
        return 'D:' . $date->format('YmdHis') . substr($offset, 0, 3) . "'" . substr($offset, 3, 2) . "'";
    }

    // ── Word (.docx) ──────────────────────────────────────────────────

    /** Returns the .docx file contents */
    public function docx(HrDocument $document): string
    {
        $data    = $this->viewData($document, 'word');
        $meta    = $data['meta'];

        // Escape &, <, > in text — PhpWord writes raw text by default, which corrupts the .docx
        Settings::setOutputEscapingEnabled(true);

        $word = new PhpWord();
        $word->setDefaultFontName('Times New Roman');
        $word->setDefaultFontSize(11);

        $info = $word->getDocInfo();
        $info->setTitle($meta['title']);
        $info->setCreator($meta['author']);
        $info->setLastModifiedBy($meta['author']);
        $info->setSubject($meta['subject']);
        $info->setKeywords($meta['keywords']);
        $info->setCompany($meta['company']);
        $info->setCreated($meta['created']->getTimestamp());
        $info->setModified($meta['modified']->getTimestamp());

        $headerSpace = 1.8 + count($data['headLines']) * 0.42
            + ($data['logoVisible'] && $data['logoUrl'] ? 1.5 : 0);

        $section = $word->addSection([
            'paperSize'    => 'A4',
            'marginTop'    => Converter::cmToTwip(max(3.2, $headerSpace)),
            'marginBottom' => Converter::cmToTwip(2.6),
            'marginLeft'   => Converter::cmToTwip(1.8),
            'marginRight'  => Converter::cmToTwip(1.8),
            'headerHeight' => Converter::cmToTwip(0.8),
            'footerHeight' => Converter::cmToTwip(0.8),
        ]);

        $this->wordFooter($section, $data);

        if ($data['layout'] === 'logo_left') {
            $this->wordHeaderLogoLeft($section, $data);
        } else {
            $this->wordHeader($section, $data);
        }

        $html   = view('admin.hr-document.word', $data)->render();
        $chunks = explode(self::PAGE_BREAK, $html);
        foreach ($chunks as $i => $chunk) {
            $xhtml = $this->wordHtml($chunk);
            if (trim(strip_tags($xhtml, '<img><table>')) !== '') {
                Html::addHtml($section, $xhtml, false, true);
            }
            if ($i < count($chunks) - 1) $section->addPageBreak();
        }

        $tmp = tempnam(sys_get_temp_dir(), 'hrdoc');
        IOFactory::createWriter($word, 'Word2007')->save($tmp);
        $this->wrapLineBreaks($tmp);
        $contents = file_get_contents($tmp);
        @unlink($tmp);

        return $contents;
    }

    private function wordHeader($section, array $data): void
    {
        $header  = $section->addHeader(Header::FIRST);
        $table   = $header->addTable(['width' => 100 * 50, 'unit' => 'pct']);
        $row     = $table->addRow();

        $row->addCell(Converter::cmToTwip(5.5));
        $row->addCell(Converter::cmToTwip(6.4), ['valign' => 'bottom'])
            ->addText($data['confidential'] ? 'Private & Confidential' : '', ['size' => 10], ['alignment' => 'center']);

        $logoCell = $row->addCell(Converter::cmToTwip(5.5));
        if ($data['logoVisible'] && $data['logoUrl']) {
            [$w, $h] = $this->fitImage($data['logoUrl'], 150, 48);
            $logoCell->addImage($data['logoUrl'], ['width' => $w, 'height' => $h, 'alignment' => 'right']);
        }

        foreach ($data['headLines'] as $line) {
            $header->addText($line, ['size' => 8, 'name' => 'Arial', 'color' => '444444'], ['spaceAfter' => 0]);
        }
    }

    /** "logo_left": logo, then company detail lines, then a thick rule */
    private function wordHeaderLogoLeft($section, array $data): void
    {
        $header  = $section->addHeader(Header::FIRST);
        $font    = ['name' => 'Calibri', 'size' => 10, 'color' => '222222'];
        $tight   = ['spaceAfter' => 0, 'spaceBefore' => 0];

        if ($data['logoVisible'] && $data['logoUrl']) {
            [$w, $h] = $this->fitImage($data['logoUrl'], 260, 70);
            $header->addImage($data['logoUrl'], ['width' => $w, 'height' => $h, 'alignment' => 'left']);
        }

        foreach ($data['headLines'] as $i => $line) {
            $last = $i === count($data['headLines']) - 1;
            $header->addText($line, $font, $tight + ($last ? ['borderBottomSize' => 18, 'borderBottomColor' => '000000', 'spaceAfter' => 60] : []));
        }
        if (!$data['headLines'] && $data['logoVisible']) {
            $header->addText('', $font, ['borderBottomSize' => 18, 'borderBottomColor' => '000000']);
        }
        if ($data['confidential']) {
            $header->addText('Private & Confidential', ['size' => 9, 'name' => 'Calibri', 'color' => '555555'], ['alignment' => 'right', 'spaceAfter' => 0]);
        }
    }

    private function wordFooter($section, array $data): void
    {
        if (!$data['footerLogoVisible'] && !$data['footerLines']) {
            return;
        }

        $logo = $data['footerLogoVisible'] && $data['logoUrl'] ? $data['logoUrl'] : null;
        $logoLeft = $data['footerLayout'] === 'logo_left';
        $textWidth = 17.4 - ($logo ? 3.4 : 0);

        $footer = $section->addFooter();
        $table = $footer->addTable([
            'width' => 100 * 50,
            'unit' => 'pct',
            'borderTopSize' => 6,
            'borderTopColor' => 'C8C8C8',
            'cellMarginTop' => 80,
        ]);
        $row = $table->addRow();
        $cellStyle = ['valign' => 'center'];

        $addLogo = function () use ($row, $logo, $logoLeft, $cellStyle) {
            [$width, $height] = $this->fitImage($logo, 110, 30);
            $row->addCell(Converter::cmToTwip(3.4), $cellStyle)->addImage($logo, [
                'width' => $width,
                'height' => $height,
                'alignment' => $logoLeft ? 'left' : 'right',
            ]);
        };

        if ($logo && $logoLeft) $addLogo();

        $cell = $row->addCell(Converter::cmToTwip($textWidth), $cellStyle);
        $paragraph = ['alignment' => $logo && $logoLeft ? 'right' : 'left', 'spaceBefore' => 0, 'spaceAfter' => 0];
        $font = ['name' => 'Arial', 'size' => 7.5, 'color' => '555555'];

        $lines = collect($data['footerLines']);
        if ($name = $lines->firstWhere('field', 'company_name')) {
            $cell->addText($name['value'], $font + ['bold' => true, 'size' => 8.5, 'color' => ltrim($data['color'], '#')], $paragraph);
        }
        $items = $lines->reject(fn ($line) => $line['field'] === 'company_name')->values();
        if ($items->isNotEmpty()) {
            $run = $cell->addTextRun($paragraph);
            foreach ($items as $i => $line) {
                if ($i > 0) $run->addText('  |  ', $font + ['color' => 'AAAAAA']);
                if ($line['field'] === 'website' && $data['footerUrl']) {
                    $run->addLink($data['footerUrl'], $line['value'], $font);
                } else {
                    $run->addText($line['value'], $font);
                }
            }
        }

        if ($logo && !$logoLeft) $addLogo();
    }

    /**
     * PhpWord's HTML import needs well-formed XHTML and ignores <style> blocks,
     * so normalise the markup and copy the print stylesheet's key rules inline.
     */
    private function wordHtml(string $html): string
    {
        $html = preg_replace('/\s+/u', ' ', $html);

        $dom = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><html><body>' . $html . '</body></html>');
        libxml_clear_errors();
        $xp = new DOMXPath($dom);

        $classStyles = [
            'title'  => 'text-align:center;font-weight:bold;text-decoration:underline;font-size:13pt;',
            'num'    => 'text-align:right;',
            'head'   => 'text-align:center;font-weight:bold;',
        ];

        foreach (iterator_to_array($xp->query('//*[@class]')) as $el) {
            /** @var DOMElement $el */
            $classes = preg_split('/\s+/', $el->getAttribute('class'));
            $style   = '';
            foreach ($classes as $class) $style .= $classStyles[$class] ?? '';

            if (in_array('page-break', $classes, true)) { $el->parentNode->removeChild($el); continue; }
            if (in_array('grid', $classes, true) && $el->nodeName === 'table') {
                $el->setAttribute('border', '1');
                $style .= 'width:100%;border-collapse:collapse;';
            }
            if (in_array('total', $classes, true) && $el->nodeName === 'tr') {
                foreach ($el->getElementsByTagName('td') as $td) $td->setAttribute('style', 'font-weight:bold;' . $td->getAttribute('style'));
            }
            if ($style !== '') $el->setAttribute('style', $style . $el->getAttribute('style'));
            $el->removeAttribute('class');
        }

        // A block-level title div becomes a paragraph so its alignment applies
        foreach (iterator_to_array($xp->query('//div[contains(@style, "text-align:center")]')) as $div) {
            $p = $dom->createElement('p');
            $p->setAttribute('style', $div->getAttribute('style'));
            while ($div->firstChild) $p->appendChild($div->firstChild);
            $div->parentNode->replaceChild($p, $div);
        }

        // Right-floated bits (e.g. "Ref: ...") have no float in Word: keep them apart with spaces
        foreach (iterator_to_array($xp->query('//span[contains(@style, "float:right")]')) as $span) {
            $span->parentNode->insertBefore($dom->createTextNode(str_repeat("\u{00A0}", 8)), $span);
            $span->removeAttribute('style');
        }

        // Images: give PhpWord explicit pixel sizes
        foreach (iterator_to_array($dom->getElementsByTagName('img')) as $img) {
            $src = $img->getAttribute('src');
            if (!$src || !is_file($src)) { $img->parentNode->removeChild($img); continue; }
            $maxH = preg_match('/height:\s*(\d+)px/', $img->getAttribute('style'), $m) ? (int) $m[1] : 50;
            [$w, $h] = $this->fitImage($src, 220, $maxH);
            $img->setAttribute('width', (string) $w);
            $img->setAttribute('height', (string) $h);
            $img->removeAttribute('style');
        }

        $body = $dom->getElementsByTagName('body')->item(0);
        $out  = '';
        foreach ($body->childNodes as $child) $out .= $dom->saveXML($child);

        return $out;
    }

    /**
     * PhpWord writes <br> inside a paragraph as a bare <w:br/> directly under <w:p>;
     * the schema requires it inside a run, so wrap it to keep strict Word versions happy.
     */
    private function wrapLineBreaks(string $docxPath): void
    {
        $zip = new \ZipArchive();
        if ($zip->open($docxPath) !== true) return;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (!preg_match('#^word/(document|header\d*|footer\d*)\.xml$#', $name)) continue;
            $xml = $zip->getFromName($name);
            $fixed = str_replace('<w:br/>', '<w:r><w:br/></w:r>', $xml);
            if ($fixed !== $xml) $zip->addFromString($name, $fixed);
        }
        $zip->close();
    }

    /** Scale an image to fit inside max width/height, keeping its aspect ratio */
    private function fitImage(string $path, int $maxW, int $maxH): array
    {
        $size = @getimagesize($path);
        if (!$size || !$size[0] || !$size[1]) return [$maxW, $maxH];
        $ratio = min($maxW / $size[0], $maxH / $size[1], 1);
        return [max(1, (int) round($size[0] * $ratio)), max(1, (int) round($size[1] * $ratio))];
    }
}
