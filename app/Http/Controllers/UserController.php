<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;
use App\Models\RestaurantBanner;
use App\Models\Product;

class UserController extends Controller
{
   public function index() 
{
    $User = User::with(['roles', 'restaurant' ])
        ->whereHas('roles', function($query) {
            $query->where('condition_dashboards', 2);
        })
        ->get();

    return view("user.index", compact('User'));
}


     public function create()
    {// $userId = Auth::id();
    //   $Role = User::get();
     $Role = Role::where('condition_dashboards', 2)->get();
    return view("user.create", compact('Role'));
    }

    // public function store(request $request){

    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required',
    //         'email' => 'required|email|unique:users,email',
    //         'contact' => 'required',
    //         'city' => 'required',
    //         'password' => 'required',
    //         'role' => 'required',
    //         'cnic' => 'required'.$request->edit_id,
    //     ]);

    //     if ($validator->fails()) {
    //         return ['errors' => $validator->errors()];
    //     }


    //     if($request->has('edit_id') && $request->edit_id != '' || $request->edit_id != null ){
    //         $Company = User::find($request->edit_id);
    //         $msg = [
    //             'success' => 'User Updated Successfully',
    //             'reload' => true
    //         ];
    //     }
    //     else{
    //         $Company = new User();
    //         $msg = [
    //             'success' => 'User Created Successfully',
    //             'redirect' => route('User.home')
    //         ];
    //     }
    //     $Company->name = $request->name;
    //     $Company->email = $request->email;
    //     $Company->contact = $request->contact;
    //     $Company->city = $request->city;
    //     $Company->cnic = $request->cnic;
    //     $Company->status = 0;
    //     $Company->password = $request->password;

    //       // Assign role
    //     $role = \Spatie\Permission\Models\Role::find($request->role);
    //     $Company->assignRole($role->name);
    //     $Company->save();

    //     return response()->json($msg);
    // }



    public function store(request $request){

    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'email' => 'required|email|unique:users,email,'.$request->edit_id,
        'contact' => 'required',
        'city' => 'required',
        'password' => $request->edit_id ? '' : 'required', // Update par password lazmi nahi
        'role' => 'required',
        'domain' => 'required',
        'restaurant_name' => 'required', // Restaurant name check
        'cnic' => 'required|unique:users,cnic,'.$request->edit_id,
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
    }

    if($request->has('edit_id') && $request->edit_id != '' || $request->edit_id != null ){
        $Company = User::find($request->edit_id);
        // Agar edit ho raha hai toh purana restaurant dhundna
        $Rest = \App\Models\Restaurant::where('owner_id', $request->edit_id)->first();
        if(!$Rest) { $Rest = new \App\Models\Restaurant(); } // Safe check

        $msg = [
            'success' => 'User & Restaurant Updated Successfully',
            'reload' => true
        ];
    }
    else{
        $Company = new User();
        $Rest = new \App\Models\Restaurant(); // Naya restaurant object
        $msg = [
            'success' => 'User & Restaurant Created Successfully',
            'redirect' => route('User.home')
        ];
        
        $Company->status = $request->status ?? 'pending';
    }

    // --- User Table Data ---
    $Company->name = $request->name;
    $Company->email = $request->email;
    $Company->contact = $request->contact;
    $Company->city = $request->city;
    $Company->cnic = $request->cnic;
 
    
    // $Rest->Nationalty_Id_Card = $request->cnic;

    if($request->password){
        $Company->password = Hash::make($request->password);
    }
    $Company->save();

    // --- Role Assignment ---
    $role = \Spatie\Permission\Models\Role::find($request->role);
    $Company->syncRoles([$role->name]);

    // --- Restaurant Table Data (Aapke Schema ke mutabiq) ---
    $Rest->name = $request->restaurant_name;
    $Rest->owner_id = $Company->id; // User ki ID yahan link ho gayi
    $Rest->email = $request->email;
    $Rest->phone = $request->contact;
    $Rest->domain = $request->domain;
    $Rest->address = $request->address; // Form se address
       $Rest->facebook_social_link = $request->facebook_social_link;
    $Rest->instagram_social_link = $request->instagram_social_link;
    $Rest->youtube_social_link = $request->youtube_social_link;
    $Rest->business_hours = $request->business_hours; // Form se address
if (!$request->has('edit_id')) {
    // Agar edit_id nahi hai to default status 'pending' set karo
    $Rest->status = $request->status ?? 'pending';
}

    $Rest->slug = \Str::slug($request->restaurant_name); // Slug unique hona zaroori hai
    
    // Logo Handling (Agar file aayi hai)
    if($request->hasFile('logo')){
        $file = $request->file('logo');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('restaurant/logos'), $filename);
        $Rest->logo = $filename;
    }

    $Rest->save();

    // User table mein restaurant_id update karna (optional)
    $Company->restaurant_id = $Rest->id;
    $Company->save();

    return response()->json($msg);
}


public function edit($id){
    // User dhoondein aur uske saath uska restaurant load karein
    $User = User::with('restaurant')->find($id);
    
    // Sirf wo roles mangwayein jinki condition_dashboards 2 hai
    $Role = \Spatie\Permission\Models\Role::where('condition_dashboards', 2)->get();
    
    return view("user.edit", compact('User', 'Role'));
}
    public function delete($id)
{
    $user = User::find($id);
    if($user){
        $user->syncRoles([]); // Remove roles
        $user->delete();
        return response()->json([
            'success' => 'User Deleted Successfully',
            'reload' => route('User.home'),
        ]);
    }
    return response()->json(['error' => 'User Not Found']);
}

public function update_user(Request $request)


{
    
   
    // 1. User find karein
    $user = \App\Models\User::find($request->edit_id);

    if ($user && $user->restaurant_id) {
        // 2. Us user ka restaurant find karein
        $restaurant = \App\Models\Restaurant::find($user->restaurant_id);

        if ($restaurant) {
            // 3. Kitchen hours are locked by default to 7:00 PM - 2:00 AM
            $restaurant->opening_time = '19:00:00';
            $restaurant->closing_time = '02:00:00';
            $restaurant->closed_from  = $request->closed_from ?: null;
            $restaurant->off_until    = $request->off_until ?: null;
            $restaurant->close_reason = $request->close_reason ?: null;

            // Checkbox logic: Agar checked hai to 1, warna 0
            $restaurant->is_closed = $request->has('is_closed') ? 1 : 0;

            // Agar reopen (unchecked) hai aur dates clear hain to reason bhi clear
            if (!$restaurant->is_closed && !$restaurant->off_until && !$restaurant->closed_from) {
                $restaurant->close_reason = null;
            }

            $restaurant->save();
  
            return redirect()->back()->with('success', 'Store settings updated successfully!');
           
        }
    }

    return redirect()->back()->with('error', 'Something went wrong!');
}

// public function domain($domain)
// {
//     // find restaurant by domain column
//     $restaurant = \App\Models\Restaurant::where('domain', $domain)->first();

//     if (!$restaurant) {
//         abort(404, 'Restaurant not found');
//     }

//     // send to view
//     return view('restourent.website.index', compact('restaurant'));
// }


}
