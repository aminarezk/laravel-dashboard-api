<?php

namespace App\Http\Controllers\Api;

use App\Category;
use App\Http\Controllers\Controller;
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
        return User::all();
        return Product::all();
        return Category::all();
    }

    public function profile(Request $request)
    {
        return response()->json($request->user());
        return Product::select('id', 'name', 'price')->get();
        return Order::where('user_id', $request->user()->id)->get();
    }
}
