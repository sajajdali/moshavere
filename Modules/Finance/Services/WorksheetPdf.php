<?php

namespace Modules\Finance\Services;

use RuntimeException;
use Symfony\Component\Process\PhpExecutableFinder;
use Symfony\Component\Process\Process;

class WorksheetPdf
{
    public static function render(string $html): string
    {
        if (extension_loaded('curl')) {
            return self::renderDocument($html);
        }

        // XAMPP's Apache and CLI can load different php.ini files. The CLI
        // renderer keeps TCPDF's cURL dependency out of the Apache process.
        $php = (new PhpExecutableFinder)->find(false);
        if (! $php) {
            throw new RuntimeException('برای تهیه PDF، افزونه cURL یا PHP خط فرمان باید در دسترس باشد.');
        }
        $process = new Process([$php, '-d', 'display_errors=stderr', dirname(__DIR__).'/bin/render-worksheet-pdf.php']);
        $process->setInput($html);
        $process->setTimeout(120);
        $process->mustRun();
        $output = $process->getOutput();
        if (! str_starts_with($output, '%PDF-')) {
            throw new RuntimeException('فایل PDF به‌درستی ساخته نشد.');
        }

        return $output;
    }

    public static function renderDocument(string $html): string
    {
        if (! extension_loaded('curl')) {
            throw new RuntimeException('افزونه cURL در PHP تولیدکننده PDF فعال نیست.');
        }
        $pdf = new \TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(true);
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 12);
        $pdf->setRTL(true);
        $fonts = dirname(__DIR__).'/resources/fonts/';
        $pdf->AddFont('vazirmatn', '', $fonts.'vazirmatn.php');
        $pdf->AddFont('vazirmatn', 'B', $fonts.'vazirmatnb.php');
        $pdf->setFontSubsetting(true);
        $pdf->setFooterFont(['vazirmatn', '', 9]);
        $pdf->SetFont('vazirmatn', '', 10);
        $pdf->AddPage();
        $pdf->writeHTML($html);

        return $pdf->Output('worksheet.pdf', 'S');
    }
}
