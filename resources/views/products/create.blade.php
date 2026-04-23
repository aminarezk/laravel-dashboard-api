@extends('layouts.app')
@include('temp.navbar')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <form action="{{route('products.store')}}" enctype="multipart/form-data" method="POST">
                @csrf
              
                <input type="text" class="form-control mb-4" name="id" placeholder="id">
                 @error('id')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
                <input type="text" class="form-control mb-4" name="name_ar"  placeholder="الاسم">
                                    @error('name_ar')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
                <input type="text" class="form-control mb-4" name="name_en"  placeholder="name">
                                    @error('name_en')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
                <input type="text" class="form-control mb-4" name="description_ar" placeholder="الوصف">
                                    @error('description_ar')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
                <input type="text" class="form-control mb-4" name="description_en"  placeholder="description">
                                    @error('description_en')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
                <input type="text" class="form-control mb-4" name="price" placeholder="price">
                                    @error('price')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<select name="category_id" class="form-control">
    <option value="">Select Category</option>

    @foreach($categories as $category)
        <option value="{{ $category->id }}">
            {{ $category->name_en }}
        </option>
    @endforeach
</select>
                                    @error('category_id')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<input type="file" name="image" class="form-control">
                                    @error('image')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

                <input type="submit" class="btn btn-success btn-block" value="Create">

            </form>
        </div>
    </div>
</div>
@endsection