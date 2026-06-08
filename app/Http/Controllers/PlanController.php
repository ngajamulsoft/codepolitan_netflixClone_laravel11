<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function showPlans()
    {
        $plans = Plan::all();
        return view('subscribe.plan',compact('plans'));
    }
}
