@extends('layouts.admin-layout')
@section('title', 'Products')
@section('content')
@if(session('success'))
<div class="alert-sp-success mb-3">&#10003; {{ session('success') }}</div>
@endif
<div class="d-flex justify-content-between align-items-center mb-4">
  <span style="color:var(--muted);font-family:'Rajdhani',sans-serif;letter-spacing:1px;">{{ count($clothes) }} Products</span>
  <a href="{{ route('clothes.create') }}" class="btn-sp-primary">+ Add Product</a>
</div>
<div class="sp-table-wrap">
  <table class="table sp-table mb-0">
    <thead><tr><th>Image</th><th>Name</th><th>Price</th><th>Category</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach ($clothes as $cloth)
      <tr>
        <td>
          @if($cloth->image)
          <img src="{{ asset('storage/' . $cloth->image) }}" width="55" height="55"
            style="object-fit:cover;border-radius:6px;border:1px solid var(--border);">
          @endif
        </td>
        <td style="font-family:'Rajdhani',sans-serif;font-weight:600;letter-spacing:1px;">{{ $cloth->name }}</td>
        <td style="color:var(--gold);font-family:'Bebas Neue',sans-serif;font-size:1.1rem;letter-spacing:1px;">${{ $cloth->price }}</td>
        <td style="color:var(--muted);font-size:0.85rem;">{{ $cloth->category->name }}</td>
        <td>
          <a href="{{ route('clothes.edit', $cloth) }}" class="btn-sp-outline" style="padding:0.3rem 0.8rem;font-size:0.75rem;margin-right:6px;">Edit</a>
          <form action="{{ route('clothes.destroy', $cloth) }}" method="POST" class="d-inline">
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

