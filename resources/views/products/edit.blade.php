@extends('layouts.app')
@extends('temp.navbar')
@section('content')
<div class="container">
    <div class="row">
        <div class="col">
            <form action={{route('products.update',$result->id)}} enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')
              
                <input type="text" class="form-control mb-4" name="name_ar" value="{{$result->name_ar}}">
                                    @error('name_ar')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

                <input type="text" class="form-control mb-4" name="name_en" value="{{$result->name_en}}">
                                    @error('name_en')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
                <input type="text" class="form-control mb-4" name="description_ar" value="{{$result->description_ar}}">
                                    @error('description_ar')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

               <input type="text" class="form-control mb-4" name="description_en" value="{{$result->description_en}}">
                                    @error('description_en')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

                <input type="number" class="form-control mb-4" name="price" value="{{$result->price}}">
                                    @error('price')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

    <select name="category_id" class="form-control mb-4">
    @foreach($categories as $category)
        <option value="{{ $category->id }}"
            {{ $result->category_id == $category->id ? 'selected' : '' }}>
            {{ $category->name_ar }} - {{ $category->name_en }}
        </option>
    @endforeach
</select>
@error('category_id')
<div class="alert alert-danger">{{ $message }}</div>
@enderror

<input type="file" class="form-control mb-4" name="image">
@error('image')
<div class="alert alert-danger">{{ $message }}</div>
@enderror

                <input type="submit" class="btn btn-success btn-block" value="Update">

            </form>
        </div>
    </div>
</div>
@endsection