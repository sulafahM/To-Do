<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

use App\Models\Todo;

class TodoController extends Controller
{
    public function index(){
         $todo = Todo::all();
    return view('index')->with('todos', $todo);

}
public function create(){
    return view('create');
}
public function details(Todo $todo){

    return view('details')->with('todos', $todo);

}

public function edit(Todo $todo)
{
        return view('edit')->with('todos', $todo);
}


public function update(Request $request, Todo $todo){

  $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);
        
    $todo->name = $request->name;
    $todo->description = $request->description;
    $todo->save();

    return redirect('/')->with('success','Todo updated!');
}


public function delete(Todo $todo){

        $todo->delete();

        return redirect('/');

    }
// 
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'description' => 'required',
    ]);

    Todo::create([
        'name' => $validated['name'],
        'description' => $validated['description'],
    ]);

    return redirect('/'); // Go back to main page after adding
}


    //
}


