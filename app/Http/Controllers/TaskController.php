<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function dashboard()
    {
        $user = session('user');

        $firstName = $user['first_name'] ?? 'Guest';

        $tasks = Task::where('user_id', $user['id'])->get();

        $totalTask = $tasks->count();

        $completedCount = $tasks->where('status', 'Done')->count();

        $inProgressCount = $tasks->where('status', '!=', 'Done')->count();

        return view('dashboard', compact(
            'firstName',
            'tasks',
            'totalTask',
            'completedCount',
            'inProgressCount'
        ));
    }

    public function index()
    {
        $tasks = Task::where('user_id', session('user')['id'])->get();

        return view('all-task', compact('tasks'));
    }

    public function search(Request $request)
    {
        $query = $request->search;

        $tasks = Task::where('user_id', session('user')['id'])
            ->where('task_name', 'LIKE', "%{$query}%")
            ->get();

        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'task_name' => 'required|string|max:255',
            'course' => 'nullable|string|max:255',
            'due_date' => 'required|date_format:Y-m-d',
            'priority' => ['required', Rule::in(['Low', 'Medium', 'High'])],
            'time' => 'required|date_format:H:i',
            'status' => ['required', Rule::in(['Not Started', 'In Progress', 'Done'])],
            'description' => 'nullable|string|max:10000',
            'notes' => 'nullable|string|max:10000',
            'url_link' => 'nullable|url:http,https|max:2048',
        ]);

        Task::create($data + ['user_id' => session('user')['id']]);

        return redirect()
            ->route('all-task')
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function detail($id)
    {
        $task = Task::where('id', $id)
            ->where('user_id', session('user')['id'])
            ->firstOrFail();

        return view('tasks.detail', compact('task'));
    }

    public function updateStatus($id)
    {
        $task = Task::where('id', $id)
            ->where('user_id', session('user')['id'])
            ->first();

        if ($task) {

            $task->update([
                'status' => 'Done'
            ]);

            return back()->with('success', 'Task selesai!');
        }

        return back()->with('error', 'Task tidak ditemukan');
    }
}