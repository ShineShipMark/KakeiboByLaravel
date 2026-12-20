<?php
namespace App\UseCases;

use App\Services\AllocationService;
use App\Data\Transaction\TransactionData;
use App\Enum\TransactionType;
use App\Services\TransactionService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class UpdateTransactionAction
{
    public function __construct(
        private TransactionService $transactionService, 
        private AllocationService $allocationService,
    )
    {
    }

    public function __invoke(int $id, TransactionData $data):void
    {
        $this->allocationService->validateRemainingAmount($data);

        DB::transaction(function () use ($id, $data){
            $this->transactionService->updateTransaction($id,$data);
            $this->allocationService->deleteAllocations($id);
            $convertedDate = new Carbon($data->date);
            if($data->type === TransactionType::Income && $data->allocations) {
                   $this->allocationService->executeCustomAllocation($data->allocations, $data->toAccountId, $id, $convertedDate);
            }
        });
    }
}