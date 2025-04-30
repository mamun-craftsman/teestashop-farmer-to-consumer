<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FarmerController extends Controller
{
    //
    public function showFarmer() {
        $agentId = Auth::user()->agent->id;
        return view('agent.farmers', compact('agentId'));
    }
}
