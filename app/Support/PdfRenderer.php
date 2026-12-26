<?php

declare(strict_types=1);

namespace app\Support;

use Dompdf\Canvas;
use Dompdf\Dompdf;
use Dompdf\FontMetrics;
use Dompdf\Options;

/** Renders a view in the pdf layout and converts it to a PDF. */
class PdfRenderer
{
    private const FONT = 'Source Sans 3';
    private const FONT_SIZE = 9.75;
    private const MUTED = [0.337, 0.384, 0.478]; // #56627a
    private const MARGIN = 42; // side margin in points, the same as in pdf.css

    /**
     * @param string $view view name relative to app/views
     * @param array $data variables of the view
     * @param array{string, string, string} $heading document, tenant and property, repeated from the second page
     */
    public function render(string $view, array $data, array $heading): string
    {
        $pdf = new Dompdf($this->options());
        $pdf->setPaper('A4');
        $pdf->loadHtml($this->html($view, $data), 'UTF-8');
        $pdf->render();

        $pdf->getCanvas()->page_script(
            function (int $page, int $pages, Canvas $canvas, FontMetrics $metrics) use ($heading): void {
                $this->drawPageTexts($page, $pages, $canvas, $metrics, $heading);
            }
        );

        return (string) $pdf->output();
    }

    private function options(): Options
    {
        // DomPdf saves metrics of the fonts here
        $fontDir = ROOT . '/tmp/dompdf';

        if (!is_dir($fontDir) && !mkdir($fontDir, 0775, true) && !is_dir($fontDir)) {
            throw new \RuntimeException("Directory {$fontDir} was not created");
        }

        return new Options([
            'chroot' => [ROOT . '/src/css', WWW . '/fonts', WWW . '/img'],
            'fontDir' => $fontDir,
            'fontCache' => $fontDir,
            'defaultFont' => self::FONT,
            'isRemoteEnabled' => false,
        ]);
    }

    /** View::render() is not used: it includes a view only once per request, so it cannot create several files. */
    private function html(string $view, array $data): string
    {
        extract($data);

        ob_start();

        try {
            require APP . "/views/{$view}.php";
            $content = ob_get_contents();
            ob_clean();

            require APP . '/views/layouts/pdf.php';

            return (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }

    private function drawPageTexts(int $page, int $pages, Canvas $canvas, FontMetrics $metrics, array $heading): void
    {
        $font = $metrics->getFont(self::FONT);
        $right = $canvas->get_width() - self::MARGIN;

        $left = static fn(float $y, string $text) =>
            $canvas->text(self::MARGIN, $y, $text, $font, self::FONT_SIZE, self::MUTED);
        $rightAligned = static fn(float $y, string $text) =>
            $canvas->text($right - $metrics->getTextWidth($text, $font, self::FONT_SIZE), $y, $text, $font, self::FONT_SIZE, self::MUTED);

        $rightAligned($canvas->get_height() - 45.5, "Strana {$page} / {$pages}");

        if ($page > 1) {
            [$document, $tenant, $property] = $heading;
            $left(38, $document);
            $rightAligned(38, $tenant);
            $rightAligned(51, $property);
        }
    }
}
