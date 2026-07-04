@extends('layouts.app')

@section('content')

<h2>Add Parent</h2>

<form action="{{ route('parents.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Name</label>

<input type="text" name="name" class="form-control">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email" name="email" class="form-control">

</div>

<div class="mb-3">

<label>Phone</label>

<input type="text" name="phone" class="form-control">

</div>

<div class="mb-3">

<label>Address</label>

<textarea name="address" class="form-control"></textarea>

</div>

<button class="btn btn-success">

Save Parent

</button>

<a href="{{ route('parents.index') }}" class="btn btn-secondary">

Back

</a>

</form>

@endsection