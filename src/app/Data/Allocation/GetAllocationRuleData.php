<?php

namespace App\Data\Allocation;

use App\Models\AllocationRule;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Lazy;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\LaravelData\Attributes\Validation\Required;

#[TypeScript]
class GetAllocationRuleData extends Data
{
    public function __construct(
        public int $id,
        #[Required, Max(255)]
        public string $name,
        #[Required,Exists('categories', 'id')]
        public int $incomeCategoryId,
        public bool $isActive,
        #[DataCollectionOf(GetAllocationRuleItemData::class)]
        /** @var GetAllocationRuleItemData[]*/
        public array $items,
    ){}

    public static function fromModel(AllocationRule $allocationRule): self
    {
        return new self(
            id: $allocationRule->id,
            name:$allocationRule->name,
            incomeCategoryId:$allocationRule->income_category_id,
            isActive:$allocationRule->is_active,
            items:$allocationRule->relationLoaded('items')
            ? GetAllocationRuleItemData::collect($allocationRule->items)->all()
            : [],
        );
    }
}