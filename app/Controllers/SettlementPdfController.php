<?php

declare(strict_types=1);

namespace app\Controllers;

use app\Actions\Settlement\CreateSettlementPdfAction;
use app\DTO\PdfFile;
use app\Support\SettlementHelper;
use DateTimeImmutable;
use DI\Attribute\Inject;
use pronajem\base\Controller;

class SettlementPdfController extends Controller
{
    #[Inject]
    private readonly CreateSettlementPdfAction $createSettlementPdf;

    /** Shows the PDF in the browser, with ?download=1 sends it as a file. */
    public function show(int $settlementId): void
    {
        $settlementType = SettlementHelper::resolveType();
        $settlement = SettlementHelper::find($settlementType, $settlementId, (int) $_SESSION['user_id']);

        $file = $this->createSettlementPdf->execute(
            $settlementType,
            SettlementHelper::calculate($settlementType, $settlement),
            new DateTimeImmutable($settlement['updated_at'] ?? $settlement['created_at'] ?? 'now')
        );

        $this->send($file, !empty($_GET['download']));
    }

    private function send(PdfFile $file, bool $download): void
    {
        header('Content-Type: application/pdf');
        header(sprintf('Content-Disposition: %s; filename="%s"', $download ? 'attachment' : 'inline', $file->name));
        header('Content-Length: ' . strlen($file->content));
        header('X-Content-Type-Options: nosniff');

        echo $file->content;
    }
}
