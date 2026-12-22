<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlanController extends Controller
{
    public function index()
    {
        $Plans = Plan::all();

        return view('plans.index', compact('Plans'));
    }

    public function create()
    {
        return view('plans.create');
    }

    public function store(request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'price_monthly' => 'required|numeric',
            // 'price_yearly' => 'required|numeric',
            // 'order_limit' => 'nullable|integer',
            // 'max_branches' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        if ($request->has('edit_id') && $request->edit_id != '' || $request->edit_id != null) {
            $plan = Plan::find($request->edit_id);
            $msg = [
                'success' => 'Plan Updated Successfully',
                'reload' => true,
            ];
        } else {
            $plan = new Plan;
            $msg = [
                'success' => 'Plan Created Successfully',
                'redirect' => route('Plans.home'), // Aapke route name ke mutabiq
            ];
        }

        // --- Plan Table Data ---
        $plan->name = $request->name;
        $plan->price_monthly = $request->price_monthly;

        $plan->save();

        return response()->json($msg);
    }

    public function delete($id)
    {
        $plan = Plan::find($id);
        if ($plan) {
            $plan->delete();

            return response()->json([
                'success' => 'Plan Deleted Successfully',
                'reload' => route('Plans.home'),
            ]);
        }

        return response()->json(['error' => 'Plan Not Found']);
    }
}
