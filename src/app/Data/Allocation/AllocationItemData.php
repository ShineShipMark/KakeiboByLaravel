<?php

namespace App\Data\Allocation;

use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AllocationItemData extends Data
{
    public function __construct(
        #[Exists('categories', 'id')]
        public int $categoryId,
        #[Min(0)]
        public int $amount,
        public ?int $toAccountId = null,
        public ?int $id = null,
    ) {}
}