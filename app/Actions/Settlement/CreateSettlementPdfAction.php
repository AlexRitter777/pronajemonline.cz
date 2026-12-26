<?php

declare(strict_types=1);

namespace app\Actions\Settlement;

use app\DTO\Contracts\SettlementResult;
use app\DTO\PdfFile;
use app\Enums\SettlementType;
use app\Support\PdfRenderer;
use DateTimeImmutable;

/**
 * Creates the PDF of a calculated settlement.
 * The caller decides what to do with the file: download, show in the browser, attach to an e-mail.
 */
final class CreateSettlementPdfAction
{
    public function __construct(private PdfRenderer $renderer)
    {}

    public function execute(SettlementType $type, SettlementResult $result, DateTimeImmutable $updatedAt): PdfFile
    {
        $input = $result->input;
        $title = $type === SettlementType::UNIVERSAL && $input->universalCalcType !== ''
            ? $input->universalCalcType
            : $type->label();

        $content = $this->renderer->render(
            "pdf/{$type->value}",
            compact('title', 'result', 'input', 'updatedAt'),
            [$title, $input->tenantName, $input->propertyAddress],
        );

        return new PdfFile(\URLify::slug("{$title} {$input->tenantName}", 100) . '.pdf', $content);
    }
}
