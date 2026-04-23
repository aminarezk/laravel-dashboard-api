<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\Finder\Finder;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $product = ProductResource::collection(Product::all());
        $data = [
            'mesg' => 'all products',
            'status' => '200',
            'data' => $product,
        ];
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validate = $validator = Validator::make($request->all(), [
            'id' =>  'required',
            'name_ar' => 'required',
            'name_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
            'price' => 'required',
            'category_id' => 'required',
            'image' => 'image|mimes:png,jpg',

        ]);
        if ($validate->fails()) {
            return response()->json(
                [
                    'mesg' => 'Validation error',
                    'status' => '200',
                    'data' => $validate->errors(),
                ]
            );
        }
        $data = $validate->validated();
        if ($request->hasFile('image')) {
            $image = $request->image;
            $image_name = rand(1, 1000) . '_' . time() . '.' . $image->extension();
            $image->move(public_path('img/product/'), $image_name);
            $data['image'] = $image_name;
        }
        $product = Product::create($data);
        return response()->json(
            [
                'mesg' => 'Created Sucessfuly',
                'status' => '200',
                'data' => $product,


            ]
        );
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $product = Product::Find($id);
        if ($product) {
            $data = [
                'mesg' => 'one product',
                'status' => '200',
                'data' => new ProductResource($product),
            ];
            return response()->json($data);
        } else {
            $data = [
                'mesg' => 'no such product',
                'status' => '200',
                'data' => null,
            ];
            return response()->json($data);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $product = Product::Find($id);
        $validate = $validator = Validator::make($request->all(), [
            'id' =>  [
                'required',
                Rule::unique('products')->ignore($id)
            ],
            'name_ar' => 'required',
            'name_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
            'price' => 'required',
            'category_id' => 'required',
            'image' => 'image|mimes:png,jpg',
        ]);
        if ($validate->fails()) {
            return response()->json(
                [
                    'mesg' => 'Validation error',
                    'status' => '200',
                    'data' => $validate->errors(),
                ]
            );
        }

        $data = $validate->validated();

        if ($request->hasFile("image")) {
            if (File::exists(public_path('/img/product/' . $product->image))) {
                File::delete(public_path('/img/product/' . $product->image));
            }
            $image = $request->image;
            $image_name = rand(1, 1000) . "_" . time() . "." . $image->extension();
            $image->move(public_path('img/product/'), $image_name);
        } else {
            $image_name = $product->image;
        }
        $data['image'] = $image_name;
        $product->update($data);
        return response()->json([
            'message' => 'Updated successfully',
            'data' => $product
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::Find($id);
        if ($product) {
            $product->delete();
            $data = [
                'mesg' => 'Deleted successfuly',
                'status' => '200',
                'data' => null,
            ];
            return response()->json($data);
        } else {
            $data = [
                'mesg' => 'no such product',
                'status' => '200',
                'data' => null,
            ];
            return response()->json($data);
        }
    }
}
