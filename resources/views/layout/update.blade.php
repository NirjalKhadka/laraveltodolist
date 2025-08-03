@extends('layout.main')
@push('head')
<title>Update todo</title>
@endpush
@section('main-section')
<div class="container">
    <div class=" d-flex justify-content-between align-items-center my-5">
        <div class="h2">update todo</div>
        <a href="" class="btn btn-primary btn-lg">Back</a>
</div>

<div class="card">
    <div class="card-body">
<form action="{{route("todo.updateData")}}" method="post">
@csrf

<label for="name" class="form-label mt-5" >Name:</label>
<input type="text" name="name" id="name" class="form-control" value="{{$todo->name}}">
<label for="work" class="form-label mt-5">Work:</label>
<input type="text" name="work" id="work" class="form-control"  value="{{$todo->work}}" >
<label for="date" class="form-label mt-5">Duedate:</label>
<input type="date" name="date" id="date" class="form-control"  value="{{$todo->date}}">
<input type="number" name="id" value="{{$todo->id}}" hidden>
<button class="btn btn-primary btn-lg mt-5">update</button>
</form>

    </div>
</div>
</div>
@endsection