<?php

namespace App\Http\Controllers;

use App\Services\AllocationService;
use App\Data\Allocation\AllocationPreviewData;

class AllocationController extends Controller
{
    public function preview(AllocationPreviewData $data, AllocationService $service) 
    {

        $allocations = $service->getPreview($data->categoryId, $data->amount);
        
        return $allocations;
    }
}
