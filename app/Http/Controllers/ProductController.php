<?php

namespace App\Http\Controllers;

use App\Category;
use App\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('products');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id' =>  'required',
            'name_ar' => 'required',
            'name_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
            'price' => 'required',
            'category_id' => 'required',
            'image' => "required|image|mimes:png,jpg|max:2048"

        ]);
        $image_name = null;
        if ($request->hasFile("image")) {
            $image = $request->image;
            $image_name = rand(1, 1000) . "_" . time() . "." . $image->extension();
            $image->move(public_path('/img/product'), $image_name);
        }

        Product::create(
            [
                'id' => $request->id,
                'name_ar' => $request->name_ar,
                'name_en' => $request->name_en,
                'description_ar' => $request->description_ar,
                'description_en' => $request->description_en,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'image' => $image_name,

            ]
        );
        return redirect()->route('home')->with('mesg_prod', 'Created successfuly');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        return view('products.show', ["result" => $product]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit',  [
            'result' => $product,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
        // $old_id = $request->old_id;
        // $product = Product::FindOrFail($old_id);
        $validatedData = $request->validate([

            'name_ar' => 'required',
            'name_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => "image|mimes:png,jpg|max:2048"
        ]);
        $image_name = null;
        if ($request->hasFile("image")) {
            if (File::exists(public_path('/img/product/' . $product->image))) {
                File::delete(public_path('/img/product/' . $product->image));
            }

            $image = $request->image;
            $image_name = rand(1, 1000) . '_' . time() . '.' . $image->extension();
            $image->move(public_path("/img/product/"), $image_name);
        } else {
            $image_name = $product->image;
        }
        $product->update($validatedData);

        return redirect()->route('home')->with('mesg_prod', 'Updated Successfuly');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function delete(Product $product)
    {
        $product->delete();
        return redirect()->route('home')->with('mesg_prod', 'Deleted successfuly');
    }
}
