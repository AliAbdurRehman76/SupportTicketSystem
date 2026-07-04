@extends('layouts.app')

@section('content')

<h2>Edit Parent</h2>

<form action="{{ route('parents.update',$parent->parent_id) }}" method="POST">

@csrf

@method('PUT')

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="{{ $parent->name }}">

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="{{ $parent->email }}">

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="{{ $parent->phone }}">

</div>

<div class="mb-3">

<label>Address</label>

<textarea
name="address"
class="form-control">{{ $parent->address }}</textarea>

</div>

<button class="btn btn-primary">

Update Parent

</button>

<a href="{{ route('parents.index') }}" class="btn btn-secondary">

Back

</a>

</form>

@endsection