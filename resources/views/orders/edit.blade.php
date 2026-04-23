@extends('layouts.app')
@extends('temp.navbar')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <form action={{route('orders.update',$result->id)}} enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')

    <select name="user_id" class="form-control mb-4">
    @foreach($users as $user)
        <option value="{{ $user->id }}" {{ $result->user_id == $user->id ? 'selected' : '' }}>
            {{ $user->name}} - {{$user->id}}
        </option>
    @endforeach
</select>
@error('user_id')
<div class="alert alert-danger">{{ $message }}</div>
@enderror


                <input type="text" class="form-control mb-4" name="total_price" value="{{$result->total_price}}">
                                    @error('total_price')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<select name="status" class="form-control mb-4">
    <option value="pending" {{ $result->status == 'pending' ? 'selected' : '' }}>pending</option>
    <option value="paid" {{ $result->status == 'paid' ? 'selected' : '' }}>paid</option>
    <option value="shipped" {{ $result->status == 'shipped' ? 'selected' : '' }}>shipped</option>
</select>
                                   @error('status')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror





                <input type="submit" class="btn btn-success btn-block" value="Update">

            </form>
        </div>
    </div>
</div>
@endsection