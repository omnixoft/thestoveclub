<?php

namespace App\Http\Controllers;

class CustomerController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function loginpage($domain = null)
    {
        $restaurant = $domain
            ? \App\Models\Restaurant::where('domain', $domain)->firstOrFail()
            : \App\Models\Restaurant::firstOrFail();

        return view('restourent.website.login', compact('restaurant'));
    }

    public function registerpage($domain = null)
    {
        $restaurant = $domain
            ? \App\Models\Restaurant::where('domain', $domain)->firstOrFail()
            : \App\Models\Restaurant::firstOrFail();

        return view('restourent.website.register', compact('restaurant'));
    }
}
