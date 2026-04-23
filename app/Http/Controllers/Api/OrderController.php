<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $order = OrderResource::collection(Order::all());
        return response()->json(
            [
                'mesg' => 'all orders',
                'data' => $order

            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' =>
            'required',
            'user_id' => 'required',
            'total_price' => 'required',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(
                [
                    'mesg' => 'validation error',
                    'error' => $validator->errors(),
                ]
            );
        }
        $data = $validator->validate();
        $data['user_id'] = $request->user()->id;
        $order = Order::create($data);
        return response()->json(
            [
                'mesg' => 'Created successfuly',
                'data' => new OrderResource($order)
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
        $order = Order::find($id);
        if ($order) {
            return response()->json(
                [
                    'mesg' => 'One order',
                    'data' => new OrderResource($order)
                ]
            );
        } else {
            return response()->json([
                'mesg' => 'no such id',
                'data' => null,
            ]);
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
        $order = Order::find($id);
        if (!$order) {
            return response()->json([
                'mesg' => 'no such order',
                'data' => null,
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'id' =>  [
                'required',
                Rule::unique('orders')->ignore($id)
            ],
            'user_id' => 'required',
            'total_price' => 'required',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(
                [
                    'mesg' => 'Validation error',
                    'data' => $validator->errors()
                ]
            );
        }
        $data = $validator->validated();
        $order->update($data);
        return response()->json(
            [
                'mesg' => 'Updated successfuly',
                'data' => new OrderResource($order)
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
        $order = Order::find($id);
        $order->delete();
        return response()->json([
            'mesg' => 'deleted successfuly',
            'data' => null,
        ]);
    }
}
