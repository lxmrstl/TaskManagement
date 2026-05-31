<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
{
    $query = Task::with('category');

    if ($request->status) {
        $query->where('status', $request->status);
    }

    if ($request->category_id) {
        $query->where('category_id', $request->category_id);
    }

    $tasks = $query->latest()->get();

    $categories = Category::all();

    return view('tasks.index', compact(
        'tasks',
        'categories'
    ));
}

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category_id' => 'required|exists:categories,id',
            'due_date' => 'required|date|after_or_equal:today'
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'due_date' => $request->due_date
        ]);

        return redirect()->back()
            ->with('success', 'Task added successfully!');
    }

    public function toggle(Task $task)
    {
        $task->status =
            $task->status == 'Pending'
            ? 'Completed'
            : 'Pending';

        $task->save();

        return redirect()->back()
            ->with('success', 'Task status updated!');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->back()
            ->with('success', 'Task deleted!');
    }
}