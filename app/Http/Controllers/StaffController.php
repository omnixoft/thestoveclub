<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    /** Roles that can never be handed out from the staff screen. */
    private const PROTECTED_ROLES = ['super-admin', 'Restaurant', 'branch', 'user', 'owner', 'admin'];

    public function index()
    {
        $authRestaurantId = Auth::user()->restaurant_id;
        $authBranchId = Auth::user()->branch_id;

        $Staff = Staff::with('user.roles')->where('branch_id', $authBranchId)->get();

        $roles = Role::whereNotIn('name', self::PROTECTED_ROLES)->get();

        return view('restourent.staff.index', compact('Staff', 'roles'));
    }

    public function store(Request $request)
    {
        // Auth user se restaurant aur branch uthayein
        $authRestaurantId = Auth::user()->restaurant_id;
        $authBranchId = Auth::user()->branch_id; // Agar owner login hai toh uski main branch

        $staff = $request->filled('edit_id') ? $this->ownStaff()->findOrFail($request->edit_id) : null;
        $user = $staff ? User::findOrFail($staff->user_id) : null;

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user?->id)],
            'password' => [$staff ? 'nullable' : 'required', 'min:8'],
            'role' => ['required', Rule::exists('roles', 'name'), Rule::notIn(self::PROTECTED_ROLES)],
            'status' => 'nullable|in:active,inactive',
            'cnic' => ['nullable', Rule::unique('staffs')->ignore($staff?->id)],
            'cnic_front' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'cnic_back' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        if ($staff) {
            $msg = ['success' => 'Staff Updated Successfully', 'reload' => true];
        } else {
            $user = new User;
            $staff = new Staff;
            $msg = ['success' => 'Staff Created Successfully', 'reload' => true];
        }

        // 1. User Update/Create
        $user->name = $request->name;
        $user->email = $request->email;
        $user->restaurant_id = $authRestaurantId;
        $user->branch_id = $authBranchId;
        // Zaroori: User ko branch assign karein
        $user->status = $request->status ?: 'active';

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Role assignment
        $user->syncRoles([$request->role]);

        // 2. Staff Details Update/Create
        $staff->user_id = $user->id;
        $staff->branch_id = $authBranchId; // Migration ke mutabiq ye field required hai
        $staff->phone = $request->phone;
        $staff->cnic = $request->cnic;
        $staff->address = $request->address;
        $staff->bike_number = $request->bike_number;
        $staff->license_number = $request->license_number;
        $staff->specialization = $request->specialization;
        $staff->shift = $request->shift;
        $staff->status = $request->status ?: 'active';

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
    private function uploadFile($file, $suffix)
    {
        // Random name: ID card scans must not be guessable.
        $name = Str::random(32).'_'.$suffix.'.'.$file->extension();
        $file->move(public_path('uploads/staff'), $name);

        return $name;
    }

    public function delete($id)
    {
        $staff = $this->ownStaff()->find($id);
        if ($staff) {
            User::where('id', $staff->user_id)->delete(); // User bhi delete ho jayega
            $staff->delete();

            return response()->json(['success' => 'Staff Deleted Successfully', 'reload' => true]);
        }

        return response()->json(['error' => 'Record Not Found']);
    }

    /** Staff of the signed-in restaurant (and branch), excluding owner/manager accounts. */
    private function ownStaff()
    {
        $auth = Auth::user();

        return Staff::whereHas('user', fn ($q) => $q
            ->where('restaurant_id', $auth->restaurant_id)
            ->when($auth->branch_id, fn ($b) => $b->where('branch_id', $auth->branch_id))
            ->whereDoesntHave('roles', fn ($r) => $r->whereIn('name', ['super-admin', 'Restaurant', 'branch'])));
    }
}
