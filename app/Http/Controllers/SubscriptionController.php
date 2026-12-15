<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Subscription;
use App\Models\Restaurant;
use App\Models\Plan;
use App\Models\User;
// use App\Models\Restaurant;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function index() 
    {
        // Sab subscriptions unke restaurant aur plan ke sath mangwa li
        $Subscriptions = Subscription::with(['restaurant', 'plan'])->get();
        $Restaurants = Restaurant::all(); // Dropdown ke liye
        $Plans = Plan::all();             // Dropdown ke liye

        return view("subscriptions.index", compact('Subscriptions', 'Restaurants', 'Plans'));
    }

    // public function store(request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'restaurant_id' => 'required',
    //         'plan_id' => 'required',
    //         'start_date' => 'required|date',
    //         'end_date' => 'required|date|after:start_date',
    //         'status' => 'required',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['errors' => $validator->errors()]);
    //     }

    //     if($request->has('edit_id') && $request->edit_id != '' || $request->edit_id != null ){
    //         $sub = Subscription::find($request->edit_id);
    //         $msg = [
    //             'success' => 'Subscription Updated Successfully',
    //             'reload' => true
    //         ];
    //     }
    //     else{
    //         $sub = new Subscription();

           
    //         $msg = [
    //             'success' => 'Subscription Assigned Successfully',
    //             'reload' => true
    //         ];
    //     }

    //     // --- Subscription Table Data ---
    //     $sub->restaurant_id = $request->restaurant_id;
    //     $sub->plan_id       = $request->plan_id;
    //     $sub->start_date    = $request->start_date;
    //     $sub->end_date      = $request->end_date;
    //     $sub->status        = $request->status; // trial, active, expired
    //     // $sub->auto_renew    = $request->has('auto_renew') ? 1 : 0;
    //     $sub->save();
    //     \App\Models\Subscription::autoExpireSubscriptions();
      
    //     return response()->json($msg);
    // }



public function store(request $request)
{
    $validator = Validator::make($request->all(), [
        'restaurant_id' => 'required',
        'plan_id' => 'required',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after:start_date',
        'status' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()]);
    }

    if($request->has('edit_id') && $request->edit_id != ''){
        $sub = Subscription::find($request->edit_id);
        $msg = ['success' => 'Subscription Updated Successfully', 'reload' => true];
    } else {
        $sub = new Subscription();
        $msg = ['success' => 'Subscription Assigned Successfully', 'reload' => true];
    }

    $sub->restaurant_id = $request->restaurant_id;
    $sub->plan_id       = $request->plan_id;
    $sub->start_date    = $request->start_date;
    $sub->end_date      = $request->end_date;
    $sub->status        = $request->status;
    $sub->auto_renew    = $request->has('auto_renew') ? 1 : 0;
    $sub->save();

    // --- AUTO ACTIVATION LOGIC ---
    // Agar subscription status 'active' ya 'trial' rakha gaya hai
    if ($sub->status == 'active' || $sub->status == 'trial') {
        
        // 1. Restaurant ko active karein
        $restaurant = \App\Models\Restaurant::find($request->restaurant_id);
        if ($restaurant) {
            $restaurant->update(['status' => 'active']);
            // 2. User (Owner) ko active karein
            \App\Models\User::where('id', $restaurant->owner_id)
                            ->update(['status' => 'active']);
        }
    }

    return response()->json($msg);
}
    public function delete($id)
    {
        $sub = Subscription::find($id);
        if($sub){
            $sub->delete();
            return response()->json([
                'success' => 'Subscription Deleted Successfully',
                'reload' => true,
            ]);
        }
        return response()->json(['error' => 'Subscription Not Found']);
    }

//   public static function autoExpireSubscriptions()
// {
//     // Aaj ki date se purani active/trial subscriptions dhundna
//     $expiredSubs = self::where('end_date', '<', now()->format('Y-m-d'))
//                         ->whereIn('status', ['active', 'trial'])
//                         ->get();

//     foreach ($expiredSubs as $sub) {
//         // 1. Subscription status 'expired' karein
//         $sub->update(['status' => 'expired']);

//         // 2. Restaurant status 'suspended' karein
//         Restaurant::where('id', $sub->restaurant_id)->update(['status' => 'suspended']);

//         // 3. User (Owner) status 'suspended' karein
//         User::where('id', $sub->restaurant->owner_id)->update(['status' => 'suspended']);
//     }

//     return count($expiredSubs);
// }
}