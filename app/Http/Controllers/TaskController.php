<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\User;

class TaskController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $showCompleted = request('show_completed'); // Ambil dari query string (misal: ?show_completed=true)
        
        if ($user->role === 'admin') {
            $dashboardMode = true;
            $query = Task::with('assignedUser');
        } else {
            $dashboardMode = false;
            $query = Task::with('assignedUser')
            ->where('assigned_to', $user->id);
        }

    // Filter hanya tugas belum selesai jika show_completed tidak aktif
    if (!$showCompleted) {
        $query->where('is_completed', false);
    }
    
    $tasks = $query->orderBy('due_date', 'asc')->get();
    return view('tasks.index', compact('tasks', 'dashboardMode'));
}


    public function dashboard()
    {
        $unfinishedTasks = Task::where('is_completed', false)->get();
        
        $nearDeadline = Task::where('is_completed', false)
        ->whereDate('due_date', '<=', now()->addDays(3))
        ->get();
        
        $tasksByUser = Task::with('assignedUser')
        ->where('is_completed', false)
        ->get();
        return view('tasks.index', [
            'tasks' => $tasksByUser,
            'dashboardMode' => true
        ]);
    }        


    public function create()
    {
        $users = User::all(); // Ambil semua user
        return view('tasks.create', compact('users'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'due_date' => 'nullable|date',
            'status' => 'required|in:Important,Medium,Biasa aja',
            'assigned_to' => 'nullable|exists:users,id',
        ]);        

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status' => $request->status,
            'assigned_to' => $request->assigned_to,
            'is_completed' => $request->has('is_completed'),
        ]);        

        return redirect()->route('tasks.index')
            ->with('success', 'Task Berhasil di tambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);
        $users = User::all(); // Tambahkan ini
        
        return view('tasks.edit', compact('task', 'users'));
    }


    public function update(Request $request, string $id)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'due_date' => 'nullable|date',
        'status' => 'required|in:Important,Medium,Biasa aja',
        'assigned_to' => 'nullable|exists:users,id',
    ]);

    $task = Task::find($id);
    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'due_date' => $request->due_date,
        'status' => $request->status,
        'is_completed' => $request->has('is_completed'),
        'assigned_to' => $request->assigned_to, // ✅ Tambahkan ini
    ]);
    
    return redirect()->route('tasks.index')
    ->with('success', 'Task Berhasil di edit');
}


    public function destroy(string $id)
    {
        $task = Task::find($id);
        $task->delete();
        return redirect()->route('tasks.index');
    }
}
