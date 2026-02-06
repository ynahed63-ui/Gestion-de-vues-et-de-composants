@extends('layouts.master')
@section('title', $title)
@section('content')
    <div class="text-center mt-5 bg-black text-gray-300 ">
        <h2 class="font-bold p-5">{{ $title }}</h2>
        <div class="p-5">
          <p class="p-5">{{ $description }}</p>
          <h2 class="p-5">{{ $price }}</h2>
        </div>
      </div>

@endsection