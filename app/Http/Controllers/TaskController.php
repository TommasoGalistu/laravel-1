<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    public function index(){
        $tasks = Task::all();

        return response()->json($tasks);
    }
    public function store(Request $request){
        $data = $request->validate([
            'title' => 'required |max:255',
            'description' => 'required',
            'long_description' => 'required'
        ]);

        $task = new Task;
        $task->title = $data['title'];
        $task->description = $data['description'];
        $task->long_description = $data['long_description'];

        $task->save();
        return response()->json(['id' => $task->id]);
    }

    public function update($id, Request $data){

        $task = Task::findOrFail($id);
        $task->title = $data['title'];
        $task->description = $data['description'];
        $task->long_description = $data['long_description'];
        $task->save();
        return response()->json($task);
    }
    public function delete(Task $task){



        $task->delete();
        return response()->json(['message' => 'spostata nel cestino']);
    }

    public function vediCancellati(){
        $tasks = Task::onlyTrashed()->get();

        return response()->json($tasks);
    }
}
