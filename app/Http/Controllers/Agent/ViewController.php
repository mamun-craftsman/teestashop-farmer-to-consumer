<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ViewController extends Controller
{
    //
    public function index(){
        return view('agent.index');
    }
    public function collection() {
        return view('agent.product-collection');
    }
    public function pay() {
        return view('agent.product-pay');
    }
    public function shipment() {
        return view('agent.product-ship');
    }
    public function payHistory() {
        return view('agent.payment-history');
    }
}
