<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ViewController extends Controller
{
    //
    public function index() {
        return view('farmer.index');
    }
    public function payHistory() {
        return view('farmer.payment-history');
    }
}
