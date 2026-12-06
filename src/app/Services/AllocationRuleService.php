<?php
namespace App\Services;

use App\Data\Allocation\GetAllocationRuleData;
use App\Data\Allocation\SaveAllocationRuleData;
use App\Data\Allocation\SaveAllocationRuleItemData;
use App\Models\AllocationRule;
use App\Models\AllocationRuleItem;
use Illuminate\Support\Facades\DB;

class AllocationRuleService
{
    private function createAllocationRuleItem(AllocationRule $allocationRule, SaveAllocationRuleItemData $data):SaveAllocationRuleItemData
    {
        $allocationRuleItem = $allocationRule->items()->create([
            'to_account_id'=> $data->toAccountId,
            'category_id' => $data->categoryId, 
            'type' => $data->type,
            'amount' => $data->amount ?? 0,
            'percentage' => $data->percentage ?? 0,
            'priority' => $data->priority,
        ]);
        return SaveAllocationRuleItemData::from($allocationRuleItem);
    }

    public function saveAllocationRule(AllocationRule $allocationRule, SaveAllocationRuleData $data): SaveAllocationRuleData
    {
        return DB::transaction(function () use ($allocationRule, $data){
            $allocationRule->fill(
                ['name' => $data->name,
                'income_category_id' => $data->incomeCategoryId,
                'is_active' => $data->isActive],
            )->save();

            $allocationRule->items()->delete();

            foreach ($data->items as $itemData) {
                $this->createAllocationRuleItem($allocationRule, $itemData);
            }

            return SaveAllocationRuleData::from($allocationRule->load('items'));
        });
    }
    
    public function getAllocationRules(): array
    {
        $rules = AllocationRule::get();
        
        $data = $rules->map(fn(AllocationRule $rule)=> 
            GetAllocationRuleData::fromModel($rule))->all();

        return $data;
    }
}