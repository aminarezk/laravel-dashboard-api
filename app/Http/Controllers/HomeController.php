<?php

namespace App\Http\Controllers;

use App\Category;
use App\Order;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = User::all();
        $name = app()->getLocale() == 'ar' ? 'name_ar' : 'name_en';
        $desc = app()->getLocale() == 'ar' ? 'description_ar' : 'description_en';
        $product = DB::table('products')->select(
            'id',
            $name . ' as name',
            $desc .  ' as description',
            'price',
            'category_id',
            'image',
            'created_at',
            'updated_at'
        )->get();
        $category = DB::table('categories')->select(
            'id',
            $name . ' as name',
            'created_at',
            'updated_at'
        )->get();
        $order = Order::all();
        return view('home', ["result" => $user, "resultP" => $product, "resultC" => $category, "resultO" => $order]);
    }
}
