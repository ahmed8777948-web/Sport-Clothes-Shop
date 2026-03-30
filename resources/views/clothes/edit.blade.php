@extends('layouts.admin-layout')
@section('title', 'Edit Product')
@section('content')
@if ($errors->any())
<div class="alert-sp-danger mb-3"><ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<div class="sp-form-card">
  <form method="POST" action="{{ route('clothes.update', $clothes->id) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="mb-3"><label class="sp-label">Name</label><input type="text" name="name" value="{{ $clothes->name }}" class="sp-input"></div>
    <div class="mb-3"><label class="sp-label">Description</label><textarea name="description" class="sp-input" rows="3">{{ $clothes->description }}</textarea></div>
    <div class="mb-3"><label class="sp-label">Price (EGP)</label><input type="number" name="price" value="{{ $clothes->price }}" class="sp-input"></div>
    <div class="mb-3">
      <label class="sp-label">Category</label>
      <select name="category_id" class="sp-input">
        @foreach ($categories as $cat)
        <option value="{{ $cat->id }}" {{ $cat->id == $clothes->category_id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-4">
      <label class="sp-label">Image</label>
      @if($clothes->image)
      <div class="mb-2"><img src="{{ asset('storage/' . $clothes->image) }}" width="90" style="border-radius:6px;border:1px solid var(--border);"></div>
      @endif
      <input type="file" name="image" class="sp-input">
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn-sp-primary px-4">Update</button>
      <a href="{{ route('clothes.index') }}" class="btn-sp-outline px-4">Cancel</a>
    </div>
  </form>
</div>
@endsection

