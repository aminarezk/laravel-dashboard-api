@extends('layouts.app')
@include('temp.navbar')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <form action="{{route('orders.store')}}" enctype="multipart/form-data" method="POST">
                @csrf
              
                <input type="text" class="form-control mb-4" name="id" placeholder="id">
                 @error('id')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<select name="user_id" class="form-control">
    <option disabled selected>Select user</option>
     @foreach ($users as $user)
        <option value={{$user->id}}>
            {{$user->name}} - {{$user->id}}
    </option>
            @endforeach

</select>
@error('user_id')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
                <input type="text" class="form-control mb-4" name="total_price"  placeholder="Total_price">
                                    @error('total_price')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<select name="status" class="form-control">
    <option disabled selected>Choose Status</option>
    <option value="pending">Pending</option>
    <option value="paid">paid</option>
    <option value="shipped">shipped</option>
</select>
                                    @error('status')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
                       



                <input type="submit" class="btn btn-success btn-block" value="Create">

            </form>
        </div>
    </div>
</div>
@endsection