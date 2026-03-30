@extends('layouts.admin-layout')
@section('title', 'Add Category')
@section('content')
<div class="sp-form-card">
  <form method="POST" action="{{ route('categories.store') }}">
    @csrf
    <div class="mb-4">
      <label class="sp-label">Category Name</label>
      @error('name')<div class="alert-sp-danger mb-2" style="padding:0.5rem 0.8rem;font-size:0.82rem;">{{ $message }}</div>@enderror
      <input type="text" name="name" class="sp-input" placeholder="e.g. Jerseys, Shorts...">
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn-sp-primary px-4">Save</button>
      <a href="{{ route('categories.index') }}" class="btn-sp-outline px-4">Cancel</a>
    </div>
  </form>
</div>
@endsection

