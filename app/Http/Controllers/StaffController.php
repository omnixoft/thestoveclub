<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
   public function index()
{
    $authRestaurantId = Auth::user()->restaurant_id;
    $authBranchId = Auth::user()->branch_id;

    $Staff = Staff::with('user.roles')->where('branch_id', $authBranchId)->get();

    // Dynamic Roles fetch karein (Spatie use kar rahe hain toh)
    // Hum 'owner' aur 'admin' ko exclude kar rahe hain takay koi staff ko admin na bana de
    $roles = \Spatie\Permission\Models\Role::whereNotIn('name', ['owner', 'admin', 'super-admin'])->get();

    return view("restourent.staff.index", compact('Staff', 'roles'));
}

//   public function store(Request $request)
// {
//     // Auth user se restaurant aur branch uthayein
//     $authRestaurantId = Auth::user()->restaurant_id;
//     $authBranchId = Auth::user()->branch_id; // Agar owner login hai toh uski main branch

//     $validator = Validator::make($request->all(), [
//         'name' => 'required|string|max:255',
//         'email' => [
//             'required', 'email',
//             Rule::unique('users')->ignore($request->user_id),
//         ],
//         'role' => 'required',
//         'cnic' => [
//             'nullable',
//             Rule::unique('staffs')->ignore($request->edit_id),
//         ],
//     ]);

//     if ($validator->fails()) {
//         return response()->json(['errors' => $validator->errors()]);
//     }

//     if ($request->filled('edit_id')) {
//         $staff = Staff::findOrFail($request->edit_id);
//         $user = User::findOrFail($staff->user_id);
//         $msg = ['success' => 'Staff Updated Successfully', 'reload' => true];
//     } else {
//         $user = new User();
//         $staff = new Staff();
//         $msg = ['success' => 'Staff Created Successfully', 'reload' => true];
//     }

//     // 1. User Update/Create
//     $user->name = $request->name;
//     $user->email = $request->email;
//     $user->restaurant_id = $authRestaurantId;
//     $user->branch_id = $authBranchId; // Zaroori: User ko branch assign karein
    
//     if (!$request->filled('edit_id')) {
//         $user->password = Hash::make($request->password ?? '12345678');
//     }
//     $user->save();

//     // Role assignment
//     $user->syncRoles([$request->role]);

//     // 2. Staff Details Update/Create
//     $staff->user_id = $user->id;
//     // $staff->restaurant_id = $authRestaurantId;
//     $staff->branch_id = $authBranchId; // Migration ke mutabiq ye field required hai
//     $staff->phone = $request->phone;
//     $staff->cnic = $request->cnic;
//     $staff->address = $request->address;
//     $staff->bike_number = $request->bike_number;
//     $staff->license_number = $request->license_number;
//     $staff->specialization = $request->specialization;
//     $staff->shift = $request->shift;
//     $staff->status = $request->status ?? 'active';

//     // Image Handling (Front & Back)
//     if ($request->hasFile('cnic_front')) {
//         $staff->cnic_front = $this->uploadFile($request->file('cnic_front'), 'f');
//     }
//     if ($request->hasFile('cnic_back')) {
//         $staff->cnic_back = $this->uploadFile($request->file('cnic_back'), 'b');
//     }

//     $staff->save();
//     return response()->json($msg);
// }
  public function store(Request $request)
{
    // Auth user se restaurant aur branch uthayein
    $authRestaurantId = Auth::user()->restaurant_id;
    $authBranchId = Auth::user()->branch_id; // Agar owner login hai toh uski main branch

    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => [
            'required', 'email',
            Rule::unique('users')->ignore($request->user_id),
        ],
        'role' => 'required',
        'cnic' => [
            'nullable',
            Rule::unique('staffs')->ignore($request->edit_id),
        ],
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
    }

    if ($request->filled('edit_id')) {
        $staff = Staff::findOrFail($request->edit_id);
        $user = User::findOrFail($staff->user_id);
        $msg = ['success' => 'Staff Updated Successfully', 'reload' => true];
    } else {
        $user = new User();
        $staff = new Staff();
        $msg = ['success' => 'Staff Created Successfully', 'reload' => true];
    }

    // 1. User Update/Create
    $user->name = $request->name;
    $user->email = $request->email;
    $user->restaurant_id = $authRestaurantId;
    $user->branch_id = $authBranchId; 
    // Zaroori: User ko branch assign karein
     $user->status = $request->status;
    
    if (!$request->filled('edit_id')) {
        $user->password = Hash::make($request->password ?? '12345678');
    }
    $user->save();

    // Role assignment
    $user->syncRoles([$request->role]);

    // 2. Staff Details Update/Create
    $staff->user_id = $user->id;
    // $staff->restaurant_id = $authRestaurantId;
    $staff->branch_id = $authBranchId; // Migration ke mutabiq ye field required hai
    $staff->phone = $request->phone;
    $staff->cnic = $request->cnic;
    $staff->address = $request->address;
    $staff->bike_number = $request->bike_number;
    $staff->license_number = $request->license_number;
    $staff->specialization = $request->specialization;
    $staff->shift = $request->shift;
    $staff->status = $request->status;

    // Image Handling (Front & Back)
    if ($request->hasFile('cnic_front')) {
        $staff->cnic_front = $this->uploadFile($request->file('cnic_front'), 'f');
    }
    if ($request->hasFile('cnic_back')) {
        $staff->cnic_back = $this->uploadFile($request->file('cnic_back'), 'b');
    }

    $staff->save();
    return response()->json($msg);
}
// Helper function for clean image upload
private function uploadFile($file, $suffix) {
    $name = time() . '_' . $suffix . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('uploads/staff'), $name);
    return $name;
}

    public function delete($id)
    {
        $staff = Staff::where('id', $id)->where('restaurant_id', Auth::user()->restaurant_id)->first();
        if ($staff) {
            User::where('id', $staff->user_id)->delete(); // User bhi delete ho jayega
            $staff->delete();
            return response()->json(['success' => 'Staff Deleted Successfully', 'reload' => true]);
        }
        return response()->json(['error' => 'Record Not Found']);
    }
}