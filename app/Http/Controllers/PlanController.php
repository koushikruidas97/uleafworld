<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;

class PlanController extends Controller
{
    // List all plans
    public function index()
    {
        $plans = Plan::all();
        return view('plans.index', compact('plans'));
    }

    // Show create form
    public function create()
    {
        return view('plans.create');
    }

    // Store new plan
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:plans,name',
            'description' => 'nullable|string',
            'min_investment' => 'required|numeric|min:0',
            'roi_percentage' => 'required|numeric|min:0',
            'bp' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
        ]);

        Plan::create($request->all());

        return redirect()->route('plans.index')->with('success', 'Plan created successfully.');
    }

    // Show edit form
    public function edit(Plan $plan)
    {
        return view('plans.edit', compact('plan'));
    }

    // Update plan
    public function update(Request $request, Plan $plan)
    {
        $request->validate([
            'name' => 'required|unique:plans,name,' . $plan->id,
            'description' => 'nullable|string',
            'min_investment' => 'required|numeric|min:0',
            'roi_percentage' => 'required|numeric|min:0',
            'bp' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
        ]);

        $plan->update($request->all());

        return redirect()->route('plans.index')->with('success', 'Plan updated successfully.');
    }

    // Delete plan
    public function destroy(Plan $plan)
    {
        $plan->delete();
        return redirect()->route('plans.index')->with('success', 'Plan deleted successfully.');
    }

    public function showagentPlan()
    {
        $plans = Plan::all();
        return view('plans.index', compact('plans'));
    }
}
