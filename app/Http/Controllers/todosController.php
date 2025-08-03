<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\todos;
class todosController extends Controller
{
    public function index(){

        $todos=todos::all();
        $data=compact('todos');
        return view ("welcome")->with($data);
    }
   public function store(Request $req){
  $req->validate(
    [
        'name'=>'required',
        'work'=>'required',
        'date'=>'required',
    ]
    );
 $todo= new todos;
 $todo->name=$req['name'];
  $todo->work=$req['work'];
   $todo->date=$req['date'];
   $todo->save();

   return redirect(route("todo.home"));
   }

   public function delete($id){
    todos::find($id)->delete();
     return redirect(route("todo.home"));
   }

   public function edit($id){
   $todo = todos::find($id);
   $data=compact('todo');
   return view("layout.update")->with($data);
}
public function updateData(Request $req)
{
    $req->validate(
    [
        'name' => 'required',
        'work' => 'required',
        'date' => 'required',
    ]
    );

    $id = $req['id'];
    $todo = todos::find($id);  // Find the todo by its ID

    if (!$todo) {
        // If the todo is not found, redirect with an error message
        return redirect()->route('todo.home')->with('error', 'Todo item not found!');
    }

    // If the todo is found, update the properties
    $todo->name = $req['name'];
    $todo->work = $req['work'];
    $todo->date = $req['date'];
    $todo->save();

    return redirect(route("todo.home"));
}


}
