<?php

namespace App\Data\Allocation;

use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AllocationData extends Data
{
    public function __construct(
        public int $id,
        public int $transactionId,
        #[Exists('categories', 'id')]
        public int $categoryId,
        #[Min(0)]
        public int $amount,
        public ?string $memo = null,
    ){}
}