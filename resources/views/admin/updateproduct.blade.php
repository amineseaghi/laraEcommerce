@extends('admin.maindesign');


@section('add_product')

    @if (session('product_message'))
        <div style="border: 1px solid blue; color:white; border-radius: 4px rounded; padding: 10px;
            background-color: green; margin-bottom: 10px;">
            {{ session('product_message')}}
        </div>
    @endif

<div class="container-fluid">
    <form action="{{route('admin.postaddproduct')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="product_title" placeholder="Entry Product Name !"><br><br>
        <textarea name="product_description">
            Product Description...!
        </textarea><br><br>
        <input type="number" name="product_quantity" placeholder="Entry Product Quantity Name !"><br><br>
        <input type="number" name="product_price" placeholder="Entry Product Price Name !"><br><br>
        <input type="file" name="product_image"><label>Add Image Here</label><br><br>
        <select name="product_category">
            @foreach ($categories as $category)
            <option value="{{$category->category}}">{{$category->category}}</option>
            @endforeach
        </select><label>Select Category</label><br><br>
        <input type="submit" name="submit" value="Add Product"><br><br>
    </form>
</div>

@endsection
