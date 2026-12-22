<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::where('branch_id', Auth::user()->branch_id)->get();

        return view('restourent.branch.tables.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'table_name' => 'required|string|max:255',
            'seats' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Use updateOrCreate for cleaner logic
        // This also ensures a user can't edit a table from another branch by spoofing edit_id
        $table = Table::updateOrCreate(
            [
                'id' => $request->edit_id,
                'branch_id' => Auth::user()->branch_id, // Security: scope by branch
            ],
            [
                'restaurant_id' => Auth::user()->restaurant_id,
                'table_name' => $request->table_name,
                'seats' => $request->seats,
                // 'status' is handled by migration default or Waiter controller
            ]
        );

        $msg = $request->edit_id ? 'Table Updated Successfully' : 'Table Created Successfully';

        return response()->json(['success' => $msg, 'reload' => true]);
    }

    public function delete($id)
    {
        // Scoping by branch_id prevents cross-branch deletion
        $table = Table::where('id', $id)
            ->where('branch_id', Auth::user()->branch_id)
            ->first();

        if (! $table) {
            return response()->json(['error' => 'Table not found or unauthorized'], 404);
        }

        $table->delete();

        return response()->json(['success' => 'Table Deleted', 'reload' => true]);
    }

    // TableController.php mein products wala method
    // ২. ফাইনাল অর্ডার সাবমিট করা

}
