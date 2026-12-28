<?php

namespace App\Data\Graph;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GraphData extends Data
{
    public function __construct(
        public int $categoryId,
        public string $categoryName,
        public int $total
    )
    {}

    public static function fromTotal(int $categoryId, string $categoryName, int $total):self
    {
        return new self(
            categoryId:$categoryId,
            categoryName:$categoryName,
            total:(int)$total
        );
    }
}