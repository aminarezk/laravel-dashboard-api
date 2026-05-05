<?php

namespace App\Http\Controllers\Api;

use App\Category;
use App\Http\Controllers\Controller;
use App\Order;
use App\Product;
use App\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role != 'admin') {
            return response()->json([
                'mesg' => 'unauthorized'
            ], 403);
        }
        return response()->json([
            'users' => User::all(),
            'products' => Product::all(),
            'categories' => Category::all(),
        ]);
    }

    public function profile(Request $request)
    {
        return response()->json([

            'users' => $request->user(),
            'products' => Product::select('id', 'name', 'price')->get(),
            'orders' => Order::where('user_id', $request->user()->id)->get(),
        ]);
    }
}
