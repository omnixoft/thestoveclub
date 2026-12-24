<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        $branches = $this->branchChoices();
        $Staff = $this->ownStaff()->with(['user.roles', 'branch'])->get();

        $roles = Role::whereNotIn('name', self::PROTECTED_ROLES)->get();

        return view('restourent.staff.index', compact('Staff', 'roles', 'branches'));
    }

    public function store(Request $request)
    {
        $staff = $request->filled('edit_id') ? $this->ownStaff()->findOrFail($request->edit_id) : null;
        $user = $staff ? User::findOrFail($staff->user_id) : null;

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user?->id)],
            'password' => [$staff ? 'nullable' : 'required', 'min:8'],
            'role' => ['required', Rule::exists('roles', 'name'), Rule::notIn(self::PROTECTED_ROLES)],
            'status' => 'nullable|in:active,inactive',
            'phone' => 'nullable|string|max:30',
            'salary_type' => 'nullable|in:monthly,daily,hourly',
            'salary_amount' => 'nullable|numeric|min:0|max:99999999',
            'shift_start_time' => 'nullable|date_format:H:i,H:i:s',
            'shift_end_time' => 'nullable|date_format:H:i,H:i:s',
            'cnic' => ['nullable', Rule::unique('staffs')->ignore($staff?->id)],
            'cnic_front' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'cnic_back' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        $branch = $this->workingBranch($request);

        if ($staff) {
            $msg = ['success' => 'Staff Updated Successfully', 'reload' => true];
        } else {
            $user = new User;
            $staff = new Staff;
            $msg = ['success' => 'Staff Created Successfully', 'reload' => true];
        }

        DB::transaction(function () use ($request, $user, $staff, $branch) {
            // 1. User Update/Create
            $user->name = $request->name;
            $user->email = $request->email;
            $user->restaurant_id = $branch->restaurant_id;
            $user->branch_id = $branch->id;
            $user->phone = $request->phone;
            $user->salary_type = $request->salary_type ?: 'monthly';
            $user->salary_amount = $request->salary_amount ?: 0;
            $user->shift_start_time = $request->shift_start_time;
            $user->shift_end_time = $request->shift_end_time;
            $user->status = $request->status ?: 'active';

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();

            // Role assignment
            $user->syncRoles([$request->role]);

            // 2. Staff Details Update/Create
            $staff->user_id = $user->id;
            $staff->branch_id = $branch->id;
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
        });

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
            // Attendance and order history belong to this login, so it is switched off, not erased.
            User::where('id', $staff->user_id)->update(['status' => 'inactive']);
            $staff->update(['status' => 'inactive']);

            return response()->json(['success' => 'Staff member deactivated. They can no longer sign in.', 'reload' => true]);
        }

        return response()->json(['error' => 'Record Not Found']);
    }

    /** Staff of the signed-in restaurant (and branch), excluding owner/manager accounts. */
    private function ownStaff()
    {
        $auth = Auth::user();

        return Staff::whereHas('user', fn ($q) => $q
            ->when(! $auth->hasRole('super-admin'), fn ($r) => $r->where('restaurant_id', $auth->restaurant_id))
            ->when($auth->branch_id, fn ($b) => $b->where('branch_id', $auth->branch_id))
            ->whereDoesntHave('roles', fn ($r) => $r->whereIn('name', ['super-admin', 'Restaurant', 'branch'])));
    }
}
