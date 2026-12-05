<?php

namespace App\Data\Transaction;

use App\Enum\TransactionType;
use App\Models\Transaction;
use App\Data\Allocation\AllocationItemData;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class TransactionData extends Data
{
    public function __construct(
        public ?int $id,
        #[Required]
        public TransactionType $type,

        #[Min(0)]
        public int $amount,

        #[Required]
        public string $date,

        public ?int $fromAccountId,
        public ?int $toAccountId,
        public ?int $categoryId,
        public ?string $description,
        public ?int $parentTransactionId = null,
        #[DataCollectionOf(AllocationItemData::class)]
        /** @var AllocationItemData[]|null */
        public ?array $allocations = [],
    ){}

    public static function fromModel(Transaction $transaction): self
    {
        return new self(
            id: $transaction->id,
            type: $transaction->type,
            amount:$transaction->amount,
            date:$transaction->date->toDateString(),
            fromAccountId:$transaction->from_account_id,
            toAccountId:$transaction->to_account_id,
            categoryId:$transaction->category_id,
            description:$transaction->description,
            // ↓ リレーションがロードされている場合は DTO の配列に自動マッピングする
            allocations: $transaction->relationLoaded('allocations')
            ? AllocationItemData::collect($transaction->allocations)->toArray()
            : [],
            parentTransactionId:$transaction->parent_transaction_id,
        );
    }
}