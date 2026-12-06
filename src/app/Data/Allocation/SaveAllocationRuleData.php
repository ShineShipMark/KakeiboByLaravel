<?php
namespace App\Data\Allocation;

use Closure;
use Illuminate\Validation\Rule;
use Spatie\LaravelData\Attributes\DataCollectionOf;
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
        // 検証は rules() に記述
        public ?int $incomeCategoryId,
        #[Required]
        public bool $isActive,
        /** @var SaveAllocationRuleItemData[] */
        #[DataCollectionOf(SaveAllocationRuleItemData::class)]
        public array $items = [],
    )
    {
    }

    /**
     * 属性では書きにくい条件付きの検証。
     * ここに書いたプロパティは属性の検証が使われなくなるので、required なども合わせて書く。
     */
    public static function rules(): array
    {
        return [
            'incomeCategoryId' => [
                'required',
                'integer',
                // 収入の子カテゴリ（基本給・賞与など）だけを許可する
                Rule::unique('allocation_rules', 'income_category_id')
                    ->ignore(request()->route('allocation_rule')),
                Rule::exists('categories', 'id')
                    ->where('type', 'income')
                    ->whereNotNull('parent_id'),
            ],
            'items' => [
                'array',
                function (string $attribute, mixed $value, Closure $fail) {
                    $items = collect($value);
                    $duplication = $items->pluck('categoryId')
                        ->duplicates()
                        ->isNotEmpty();
                    if($duplication) $fail('同じカテゴリが複数の項目に指定されています');
                    $total = $items->where('type', 'percentage')->sum('percentage');

                    if($total> 100) $fail('割合の合計が100%を超えています');
                }
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            'incomeCategoryId.unique' => 'この収入カテゴリーにはすでにルールが存在しています',
            'incomeCategoryId.required' => '収入カテゴリを選んでください',
            'incomeCategoryId.exists' => '収入の小カテゴリを選んでください',
        ];
    }
}