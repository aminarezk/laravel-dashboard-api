<?php

namespace App\Http\Controllers\Api;

use App\Category;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $category = CategoryResource::collection(Category::all());
        $data = [
            'mesg' => 'All categories',
            'status' => '200',
            'data' => $category,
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
            'id' => 'required',
            'name_ar' => 'required',
            'name_en' => 'required',

        ]);
        if ($validator->fails()) {
            return response()->json([
                'mesg' => 'validation error',
                'data' => $validate->errors(),
            ]);
        }
        $data = $validate->validated();
        $category = Category::create($data);
        return response()->json(
            [
                'mesg' => 'Created Successfuly',
                'data' => new CategoryResource($category),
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
        $category = Category::Find($id);
        return response()->json(
            [
                'mesg' => 'one category',
                'data' => $category
            ]
        );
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
        $category = Category::Find($id);
        $validator = Validator::make($request->all(), [
            'id' =>  [
                'required',
                Rule::unique('products')->ignore($id)
            ],
            'name_ar' => 'required',
            'name_en' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(
                [
                    'mesg' => 'validation error',
                    'erroe' => $validator->errors(),
                ]
            );
        }
        $data = $validator->validate();
        $category->update($data);
        return response()->json(
            [
                'mesg' => 'Updated successfuly',
                'data' => $category
            ]
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $category = Category::Find($id);
        $category->delete();
        return response()->json(
            [
                'mesg' => 'Deleted successfuly',
                'data' => null,
            ]
        );
    }
}
