<?php

namespace App\Data\Allocation;

use Illuminate\Validation\Rule;
use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AllocationItemData extends Data
{
    public function __construct(
        public int $categoryId,
        #[Min(0)]
        public int $amount,
        #[Required, Exists('accounts','id')]
        public ?int $toAccountId,
        public ?int $id = null,
    ) {}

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