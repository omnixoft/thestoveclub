@extends('layouts.admin_new')

@section('title', 'Add dish')
@section('page-title', 'Add dish')
@section('page-subtitle', 'Price, sizes, options and add-ons')

@section('content')
<div class="page-head">
  <div><h2>New dish</h2></div>
  <div class="sp"><a href="{{ route('Product.home') }}" class="btn btn-line">&larr; All dishes</a></div>
</div>
@include('restourent.product.form', ['product' => null])
@endsection
