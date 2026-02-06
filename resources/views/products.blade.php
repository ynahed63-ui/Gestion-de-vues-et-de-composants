@extends('layouts.master')
@section('title', 'Products')
@section('content')
    <div class="text-center mt-5">
        <h2 class="font-bold">products list</h2>
        <div class="flex justify-between">
          @foreach ($products as $product)
            <x-product-card :product="$product" />
          @endforeach
        </div>
      </div>
@endsection
