@extends('layouts.admin-layout')
@section('title', 'Edit Category')
@section('content')
<div class="sp-form-card">
  <form method="POST" action="{{ route('categories.update', $category) }}">
    @csrf @method('PUT')
    <div class="mb-4">
      <label class="sp-label">Category Name</label>
      @error('name')<div class="alert-sp-danger mb-2" style="padding:0.5rem 0.8rem;font-size:0.82rem;">{{ $message }}</div>@enderror
      <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" class="sp-input">
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn-sp-primary px-4">Update</button>
      <a href="{{ route('categories.index') }}" class="btn-sp-outline px-4">Cancel</a>
    </div>
  </form>
</div>
@endsection

