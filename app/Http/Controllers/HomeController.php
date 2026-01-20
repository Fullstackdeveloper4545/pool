<?php

namespace App\Http\Controllers;

// App\Http\Controllers\HomeController.php

use App\Models\PricingPlan;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $plans = PricingPlan::orderBy('price')->get();

        return view('home', compact('plans'));
    }
    public function dashboard()
    {
        $user = Auth::user();

        return view('dashboard', compact('user'));
    }
}

