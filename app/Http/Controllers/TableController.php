<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Order;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TableController extends Controller
{
    public function index()
    {
        $branches = $this->branchChoices();
        $user = Auth::user();
        $tables = Table::whereIn('branch_id', $user->branch_id ? [$user->branch_id] : $branches->pluck('id'))
            ->orderBy('branch_id')->orderBy('table_name')->get();

        return view('restourent.branch.tables.index', compact('tables', 'branches'));
    }

    public function store(Request $request)
    {
        $table = $request->filled('edit_id') ? $this->ownTable($request->edit_id) : null;
        $branchId = $table?->branch_id ?? $this->workingBranch($request)->id;

        $validator = Validator::make($request->all(), [
            'table_name' => ['required', 'string', 'max:50', Rule::unique('tables')->where('branch_id', $branchId)->ignore($table?->id)],
            'seats' => 'nullable|integer|min:1|max:100',
        ], ['table_name.unique' => 'This branch already has a table with that name.']);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $table ??= new Table(['branch_id' => $branchId, 'restaurant_id' => Branch::findOrFail($branchId)->restaurant_id]);
        $table->fill($validator->validated())->save();

        return response()->json(['success' => $request->filled('edit_id') ? 'Table Updated Successfully' : 'Table Created Successfully', 'reload' => true]);
    }

    public function delete($id)
    {
        $table = $this->ownTable($id);
        abort_if(Order::where('table_id', $table->id)->unfinished()->exists(), 422, 'This table has an open order.');
        $table->delete();

        return response()->json(['success' => 'Table Deleted', 'reload' => true]);
    }

    private function ownTable($id): Table
    {
        $user = Auth::user();

        return Table::whereIn('branch_id', $user->branch_id ? [$user->branch_id] : $this->branchChoices()->pluck('id'))->findOrFail($id);
    }
}
