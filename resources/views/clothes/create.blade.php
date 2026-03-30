@extends('layouts.admin-layout')
@section('title', 'Add Product')
@section('content')
@if ($errors->any())
<div class="alert-sp-danger mb-3"><ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<div class="sp-form-card">
  <form method="POST" action="{{ route('clothes.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3"><label class="sp-label">Name</label><input type="text" name="name" class="sp-input" placeholder="Product name"></div>
    <div class="mb-3"><label class="sp-label">Description</label><textarea name="description" class="sp-input" rows="3" placeholder="Product description"></textarea></div>
    <div class="mb-3"><label class="sp-label">Price (EGP)</label><input type="number" name="price" class="sp-input" placeholder="0.00"></div>
    <div class="mb-3">
      <label class="sp-label">Category</label>
      <select name="category_id" class="sp-input">
        <option value="">Select Category</option>
        @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
      </select>
    </div>
    <div class="mb-4"><label class="sp-label">Image</label><input type="file" name="image" class="sp-input"></div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn-sp-primary px-4">Save Product</button>
      <a href="{{ route('clothes.index') }}" class="btn-sp-outline px-4">Cancel</a>
    </div>
  </form>
</div>
@endsection

