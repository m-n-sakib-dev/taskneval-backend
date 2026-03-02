<?php

namespace App\Http\Controllers;

use App\Models\Tasks;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    public function index()
    {
        $tasks = Tasks::with('assignedTo', 'assignedBy')->get();
        return response()->json($tasks);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'title' => 'required|string|max:255|min:10',
                'description' => 'required|string|min:100',
                'assigned_to' => 'nullable|exists:users,id'
            ],
            [
                'title.required' => "Title can't be empty",
                'title.max' => "Title length must be smaller than 255 character",
                'title.min' => "Title must have at least 10 character",
                'assigned_to.exists' => 'Assigned user is not found',
                'description.required' => "Description Can't be empty",
                'description.min' => "Description must have at least 100 character",
            ]
        );

        $task = Tasks::create([
            ...$data,
            'assigned_by' => $request->user()->id,
        ]);

        return response()->json($task, 201);
    }

    public function getMyTasks(Request $request)
    {
        return response()->json($request->user()->assignedTasks()->with('assignedBy')->get());
    }

    public function show(Tasks $task)
    {
        return response()->json($task->load(['assignedTo', 'assignedBy']));
    }


    public function update(Request $request, Tasks $task)
    {
        $data = $request->validate(
            [
                'title' => 'sometimes|string|max:255|min:10',
                'description' => 'sometimes|string|min:100',
                'assigned_to' => 'sometimes|nullable|exists:users,id',
                'status' => 'sometimes|string',
            ],
            [
                'title.max' => "Title length must be smaller than 255 character",
                'title.min' => "Title must have at least 10 character",
                'assigned_to.exists' => 'Assigned user is not found',
                'description.min' => "Description must have at least 100 character",
            ]
        );

        $task->update($data);
        return response()->json($task, 201);
    }

    public function updateStatus(Request $request, Tasks $task)
    {
        if ($request->user()->id !== $task->assigned_to) {
            return response()->json([
                'status' => false,
                'message' => "Forbidden: You are not assigned to this task.",
            ], 403);
        }
        $data = $request->validate(
            [
                'status' => 'required|string',
            ],
            [
                'status.required' => "Status can't be empty",
            ]
        );

        $task->update($data);
        return response()->json($task, 200);
    }


    public function destroy(Tasks $task)
    {
        $task->delete();
        return response()->json(['message' => 'Task deleted'], 200);
    }
}
