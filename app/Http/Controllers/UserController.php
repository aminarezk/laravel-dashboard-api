<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{

    public function index()
    {
        return view("users");
    }
    public function show($id)
    {
        $user = User::FindOrFail($id);
        return view('users.show', ["result" => $user]);
    }

    public function delete($id)
    {
        $user = User::FindOrFail($id);
        $user->delete();
        return redirect()->route('home')->with('mesg', "Deleted Successfuly");
    }

    public function edit($id)
    {
        $user = User::FindOrFail($id);
        return view('users.edit', ["result" => $user]);
    }
    public function saveupdate(Request $request)
    {
        $old_id = $request->old_id;
        $user = User::FindOrFail($old_id);

        $validatedData = $request->validate([
            'id' =>  [
                'required',
                Rule::unique('products')->ignore($old_id),
            ],
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'role' => 'required',
            'created_at' => 'required',
            'updated_at' => 'required',
        ]);


        $user->update(
            [
                'id' => $request->id,
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'role' => $request->role,
                'created_at' => $request->created_at,
                'updated_at' => $request->updated_at
            ]
        );
        return redirect()->route('home')->with('mesg', 'Updated successfuly');
    }
}
