<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    public function index(Request $request){
        $user = $request->user();

        $query = Task::where('user_id', $user->id);

        if($request->has('completed')){
            $isCompleted = (bool) $request->query('completed');
            $query->where('completed', $isCompleted);
        }

        $tasks = $query->get();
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
        $task->user_id = $request->user()->id;

        $task->save();
        return response()->json(['id' => $task->id]);
    }

    public function update($id, Request $request){


        $task = Task::where('user_id', $request->user()->id)
                        ->where('id', $id)
                        ->firstOrFail();

        $task->update($request->all());


        return response()->json($task);
    }
    public function destroy(Task $task, Request $request){

        $request->user()->task()->findOrFail($task->id)->delete();
        return response()->json(['message' => 'spostata nel cestino']);
    }
    public function show($id, Request $request){
        $task = Task::where('user_id', $request->user()->id)->where('id', $id)->firstOrFail();

        return response()->json(['task' => $task]);
    }

    public function vediCancellati(){
        $tasks = Task::onlyTrashed()->get();

        return response()->json($tasks);
    }

    public function prove(){
        $tasks = Task::all();

        return response()->json(['tasks' => $tasks]);
    }
}
