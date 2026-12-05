<?php
namespace App\Data\Allocation;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SaveAllocationRuleData extends Data
{
    public function __construct(
        #[Required,Max(255)]
        public string $name,
        public ?int $incomeCategoryId,
        #[Required]
        public bool $isActive,
        /** @var SaveAllocationRuleItemData[] */
        #[DataCollectionOf(SaveAllocationRuleItemData::class)]
        public array $items = [],
    )
    {
    }
}