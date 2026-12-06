<?php
namespace App\Http\Controllers;

use App\Data\Allocation\GetAllocationRuleData;
use App\Data\Allocation\SaveAllocationRuleData;
use App\Models\AllocationRule;
use App\Services\AllocationRuleService;
use Inertia\Inertia;

class AllocationRuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(AllocationRuleService $service)
    {
        $rules = $service->getAllocationRules(); 
        return Inertia::render('AllocationRuleIndex',['ruleIndex'=> $rules]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('AllocationRule');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveAllocationRuleData $data, AllocationRuleService $service)
    {
        $service->saveAllocationRule(new AllocationRule(), $data);

        return redirect()->route('allocation-rules.index')->with('message', '登録完了');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AllocationRule $allocationRule)
    {
        $data = GetAllocationRuleData::fromModel($allocationRule->load('items'));

        return Inertia::render('AllocationRule',[
            'rule' => $data 
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AllocationRule $allocationRule, SaveAllocationRuleData $data, AllocationRuleService $service)
    {
        $service->saveAllocationRule($allocationRule, $data);

        return redirect()->route('allocation-rules.edit', $allocationRule)->with('message', '編集完了');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AllocationRule $allocationRule)
    {
        $allocationRule->delete();

        return redirect()->route('allocation-rules.index')->with('message', '削除完了');
    }
}
