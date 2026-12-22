<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;

class CustomerController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function loginpage($domain = null)
    {
        $restaurant = $domain
            ? Restaurant::where('domain', $domain)->firstOrFail()
            : Restaurant::firstOrFail();

        return view('restourent.website.login', compact('restaurant'));
    }

    public function registerpage($domain = null)
    {
        $restaurant = $domain
            ? Restaurant::where('domain', $domain)->firstOrFail()
            : Restaurant::firstOrFail();

        return view('restourent.website.register', compact('restaurant'));
    }
}
