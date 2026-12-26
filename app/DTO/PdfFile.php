<?php

declare(strict_types=1);

namespace app\DTO;

final readonly class PdfFile
{
    public function __construct(
        public string $name,
        /** binary PDF content */
        public string $content,
    ) {}
}
