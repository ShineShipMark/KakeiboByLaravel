<?php

namespace App\Services;

use App\Data\Graph\GraphData;
use App\Data\Graph\GraphFilterData;
use App\Models\Transaction;
use Illuminate\Support\Collection;

class GraphService
{
    public function calculateTotal(GraphFilterData $data):Collection
    {
        $calculateTotalData = Transaction::query()
            ->join('categories as child', 'child.id', '=','transactions.category_id')
            ->join('categories as parent', 'parent.id', '=', 'child.parent_id')
            ->where('transactions.type', 'expense')
            ->whereDate('transactions.date', '>=', $data->startDate)
            ->whereDate('transactions.date', '<=', $data->endDate)
            ->groupBy('parent.id','parent.name')
            ->select('parent.id as category_id', 'parent.name as category_name')
            ->selectRaw('SUM(transactions.amount) as total')
            ->get();

        $totalDataList = $calculateTotalData->map(
            fn($totalData)=>GraphData::fromTotal($totalData->category_id, $totalData->category_name, $totalData->total)
        );

        return GraphData::collect($totalDataList);
    }
}