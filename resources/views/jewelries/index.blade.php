@extends('layouts.admin-layout')
@section('title', 'Jewelries')
@section('content')
<h2>Jewelries</h2>
<a href="{{route('jewelries.create')}}" class="btn btn-primary mb-3">
    Add Jewelry</a>
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}

</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($jewelries as $jewelry)
        <tr>
            <td>{{ $jewelry->name }}</td>
            <td>${{ $jewelry->price }}</td>
            <td>{{ $jewelry->category->name }}</td>

            <td>
                @if($jewelry->image)
                <img src="{{ asset('storage/' . $jewelry->image) }}" width="80">
                @endif
            </td>

            <td>
                <a href="{{ route('jewelries.edit', $jewelry) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('jewelries.destroy', $jewelry) }}"
                    method="POST" class="d-inline">
                    @csrf @method('DELETE')

                    <button class="btn btn-danger btn-sm" onclick="return 
confirm('Delete?')">Delete</button>
                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>
@endsection