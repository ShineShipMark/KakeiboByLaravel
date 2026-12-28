<?php

namespace App\Data\Graph;

use Spatie\LaravelData\Attributes\Validation\AfterOrEqual;
use Spatie\LaravelData\Attributes\Validation\Date;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GraphFilterData extends Data
{
    public function __construct(
        // 日付は TransactionData と同じく string で受け取り、形式は #[Date] で検証する
        #[Date]
        public string $startDate,
        #[Date, AfterOrEqual('startDate')]
        public string $endDate
    )
    {}

    public static function prepareForPipeline(array $properties): array
    {
        $properties['startDate'] ??= now()->subMonthNoOverflow()->toDateString();
        $properties['endDate']   ??= now()->toDateString();
        return $properties;
    }
}
