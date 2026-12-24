@extends('layouts.admin_new')

@section('title', 'Edit dish')
@section('page-title', 'Edit dish')
@section('page-subtitle', 'Price, sizes, options and add-ons')

@section('content')
<div class="page-head">
  <div><h2>{{ $product->name }}</h2></div>
  <div class="sp"><a href="{{ route('Product.home') }}" class="btn btn-line">&larr; All dishes</a></div>
</div>
@include('restourent.product.form')
@endsection
