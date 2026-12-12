<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
{
    $orders = Order::with('user', 'items.product')->latest()->get();

    return view('orders.index', compact('orders'));
}
}
