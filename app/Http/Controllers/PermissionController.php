<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::get();

        return view('permission.index', compact('permissions'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:permissions,name,'.$request->edit_id,
        ]);

        if ($validator->fails()) {
            return ['errors' => $validator->errors()];
        }

        if ($request->has('edit_id') && $request->edit_id != null) {
            $permission = Permission::find($request->edit_id);
            $msg = [
                'success' => 'Permission Updated Successfully',
                'reload' => true,
            ];
        } else {
            $permission = new Permission;
            $msg = [
                'success' => 'Permission Created Successfully',
                'redirect' => route('permission.home'),
            ];
        }

        $permission->name = $request->name;
        $permission->save();

        return response()->json($msg);
    }

    public function delete($id)
    {
        $permission = Permission::find($id);
        if ($permission) {
            $permission->delete();
            $msg = [
                'success' => 'Permission Deleted Successfully',
                'reload' => route('permission.home'),
            ];
        } else {
            $msg = ['error' => 'Permission Not Found'];
        }

        return response()->json($msg);
    }
}
