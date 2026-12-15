<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
     
   public function index()
    {// $userId = Auth::id();
       $Role = Role::where('condition_dashboards',2)->paginate(10);
      return  view("role.index",compact('Role'));
    }

    public function store(request $request){

        $validator = Validator::make($request->all(), [
            'condition_dashboards' => 'required|unique:roles,condition_dashboards',
            'name' => 'required|unique:roles,name,'.$request->edit_id,
        ]);

        if ($validator->fails()) {
            return ['errors' => $validator->errors()];
        }


        if($request->has('edit_id') && $request->edit_id != '' || $request->edit_id != null ){
            $Company = Role::find($request->edit_id);
            $msg = [
                'success' => 'Role Updated Successfully',
                'reload' => true
            ];
        }
        else{
            $Company = new Role();
            $msg = [
                'success' => 'Role Created Successfully',
                'redirect' => route('Role.home')
            ];
        }
        $Company->name = $request->name;
        $Company->condition_dashboards = $request->condition_dashboards;
        // $Company->district_type = $request->district_type;
        // $Company->taluka_type = $request->taluka_type;
        // $Company->tappa_type = $request->tappa_type;
        // $Company->role_order = $request->role_order;
     
        $Company->save();

        return response()->json($msg);
    }

    public function delete($id)
    {

        $company = Role::find($id);
        if ($company) {
            $company->delete();
            $msg = [
                'success' => 'Role Deleted Successfully',
                'reload' =>  route('Role.home'),
            ];
        } else {
            $msg = ['error' => 'Role Not Found'];
        }
        return response()->json($msg);
    }

   public function assignPermission(Request $request)
{
    $role = Role::findOrFail($request->role_id);

    $permissions = Permission::whereIn(
        'id',
        $request->permission_id ?? []
    )->get();

    $role->syncPermissions($permissions);

    return back()->with('success','Permissions assigned successfully');
}


public function rolePermissionPage($id)
{
    $role = Role::findOrFail($id);
    $permissions = Permission::all();
    $rolePermissions = $role->permissions->pluck('id')->toArray();

    return view('role.permission', compact('role','permissions','rolePermissions'));
}

}
