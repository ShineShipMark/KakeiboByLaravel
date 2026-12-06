<?php
namespace App\Data\Allocation;

use App\Enum\AllocationType;
use Illuminate\Validation\Rule;
use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\RequiredIf;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SaveAllocationRuleItemData extends Data
{
    public function __construct(
        public ?int $id,
        #[Required, Exists('accounts', 'id')]
        public ?int $toAccountId,
        public int $categoryId,
        #[Required]
        public AllocationType $type,
        #[RequiredIf('type', 'fixed'), Min(0)]
        public ?float $amount,
        #[RequiredIf('type', 'percentage'), Min(0), Max(100)]
        public ?float $percentage,
        #[Min(1)]
        public int $priority = 1,
    )
    {
    }

    public static function rules(): array
    {
        return [
            'categoryId' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('type', 'expense')
                    ->whereNull('parent_id')
            ],
        ];
    }

      public static function messages(): array
    {
        return [
            'categoryId.exists' => '支出の大カテゴリを選んでください',
        ];
    }
}