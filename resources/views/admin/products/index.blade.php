@extends('layouts.admin')
@section('content')

<div class="py-5">
    <a href="{{ url('products/create') }}" class="btn btn-dark mb-3">أضف منتج جديد</a>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">اسم المنتج</th>
      <th scope="col">الصنف</th>
      <th scope="col">السعر</th>
      <th scope="col">الكمية</th>
      <th scope="col">الأحداث</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($products as $Key=>$product)
 <tr>
      <th scope="row">{{++$Key}}</th>
      <td>{{$product->name}}</td>
      <td>{{$product->category->name}}</td>
      <td>{{$product->price}}</td>
      <td>{{$product->quantity}}</td>
      <td>
        <a href="{{url('products/delete/'.$product->id)}}" class="btn btn-danger">حذف</a>
        <a href="{{url('products/edit/'.$product->id)}}" class="btn btn-info">تعديل</a>
    </td>
    </tr>
    @endforeach


  </tbody>
</table>
</div>
@endsection
