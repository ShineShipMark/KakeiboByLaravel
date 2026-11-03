<?php

namespace App\Http\Controllers;

use App\Services\AllocationService;
use App\Data\Allocation\AllocationData;
use App\Data\Allocation\AllocationPreviewData;
use App\Data\Allocation\SaveAllocationRuleData;
use App\Services\AllocationRuleItemService;
use App\Services\AllocationRuleService;
use Inertia\Inertia;

class AllocationController extends Controller
{
    public function preview(AllocationPreviewData $data, AllocationService $service) 
    {

        $allocations = $service->getPreview($data->categoryId);
        
        return back()->with('allocations', AllocationData::collect($allocations));
    }
}
