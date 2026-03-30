@extends('layouts.admin-layout')
@section('title', 'Categories')
@section('content')
@if(session('success'))
<div class="alert-sp-success mb-3">&#10003; {{ session('success') }}</div>
@endif
<div class="d-flex justify-content-between align-items-center mb-4">
  <span style="color:var(--muted);font-family:'Rajdhani',sans-serif;letter-spacing:1px;">{{ count($categories) }} Categories</span>
  <a href="{{ route('categories.create') }}" class="btn-sp-primary">+ Add Category</a>
</div>
<div class="sp-table-wrap">
  <table class="table sp-table mb-0">
    <thead><tr><th>Name</th><th>Slug</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($categories as $cat)
      <tr>
        <td style="font-family:'Rajdhani',sans-serif;font-weight:600;letter-spacing:1px;">{{ $cat->name }}</td>
        <td style="color:var(--muted);font-size:0.85rem;">{{ $cat->slug }}</td>
        <td>
          <a href="{{ route('categories.edit', $cat->id) }}" class="btn-sp-outline" style="padding:0.3rem 0.8rem;font-size:0.75rem;margin-right:6px;">Edit</a>
          <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button style="background:none;border:1px solid #333;color:#f66;border-radius:5px;padding:4px 12px;font-size:0.75rem;cursor:pointer;font-family:'Rajdhani',sans-serif;letter-spacing:1px;"
              onclick="return confirm('Delete?')">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection

