<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(){
        $tasks = Task::all();
        return view('index', ['task' => $tasks]);
    }


    public function show($id){
        $tasks = Task::findOrFail($id);
        return view('show', ['task' => $tasks]);
    }
    //
}
