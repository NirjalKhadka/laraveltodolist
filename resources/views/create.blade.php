@extends('layout.main')
@push('head')
<title>Add todo</title>
@endpush
@section('main-section')
<div class="container">
    <div class=" d-flex justify-content-between align-items-center my-5">
        <div class="h2">Add todo</div>
        <a href="{{route("todo.home")}}" class="btn btn-primary btn-lg">Back</a>
</div>

<div class="card">
    <div class="card-body">
<form action="{{route("todo.store")}}" method="post">
@csrf
<label for="name" class="form-label mt-5" >Name:</label>
<input type="text" name="name" id="name" class="form-control">
<div class="text-danger">
    @error('name')
    {{$message}}
    @enderror
</div>
<label for="work" class="form-label mt-5">Work:</label>
<input type="text" name="work" id="work" class="form-control">
<div class="text-danger">
    @error('work')
    {{$message}}
    @enderror
</div>
<label for="date" class="form-label mt-5">Duedate:</label>
<input type="date" name="date" id="date" class="form-control">
<div class="text-danger">
    @error('date')
    {{$message}}
    @enderror
</div>
<button class="btn btn-primary btn-lg mt-5">Add Todo</button>
</form>

    </div>
</div>
</div>
@endsection