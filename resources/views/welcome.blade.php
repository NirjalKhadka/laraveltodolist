@extends('layout.main')
@push('head')
<title>TODOLIST APP</title>
@endpush
@section('main-section')
<div class="container">
    <div class=" d-flex justify-content-between align-items-center my-5">
        <div class="h2">All todos</div>
        <a href="{{route("todo.create")}}" class="btn btn-primary btn-lg">Add todo</a>
</div>

<table class="table table-stripped table-dark">
    <tr>
        <th>Name</th>
        <th>Work</th>
        <th>Duedate</th>
        <th>ACtion</th>
    </tr>
    @foreach($todos as $todo)
    <tr valign='middle'>
        <td>{{$todo->name}}</td>
        <td>{{$todo->work}}</td>
        <td>{{$todo->date}}</td>
         <td><a href="{{route("todo.edit",$todo->id)}}" class="btn btn-danger btn-sml">Update</a>
        <a href="{{route("todo.delete",$todo->id)}}" class="btn btn-danger btn-sml">Delete</a></td>
    </tr>
    @endforeach
</table>
</div>
@endsection