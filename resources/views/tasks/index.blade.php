@extends('layouts.app')

@section('content')
    <h1 class="mb-4">
        {{ isset($dashboardMode) && $dashboardMode ? 'Dashboard: Semua Tugas User' : 'My To-Do List' }}
    </h1>

    <p>Anda login sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</p>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(request('show_completed'))
        <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-secondary mb-3">Sembunyikan Tugas Selesai</a>
    @else
        <a href="{{ route('tasks.index', ['show_completed' => true]) }}" class="btn btn-sm btn-secondary mb-3">Tampilkan Tugas Selesai</a>
    @endif

    @if ($tasks->isEmpty())
        <p>No tasks found. <a href="{{ route('tasks.create') }}">Add one!</a></p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>

                    @if(isset($dashboardMode) && $dashboardMode)
                        <th>Assigned To</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Actions</th>
                        @endif
                    @else
                        <th>Completed</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                @php
                    $dueDate = $task->due_date ? \Carbon\Carbon::parse($task->due_date) : null;
                    $daysLeft = $dueDate ? intval(now()->diffInDays($dueDate, false)) : null;
                @endphp

                    @if(isset($dashboardMode) && $dashboardMode)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->description }}</td>
                            <td>{{ $task->assignedUser->name ?? '-' }}</td>
                            <td>
                                {{ $dueDate ? $dueDate->format('d M Y H:i') : '-' }}
                                @if ($daysLeft !== null)
                                    @if ($daysLeft < 0)
                                        <span class="badge bg-dark">❌ Lewat deadline</span>
                                    @elseif ($daysLeft <= 3)
                                        <span class="badge bg-danger">⚠️ Deadline H-{{ $daysLeft }}</span>
                                    @endif
                                @endif
                            </td>
                            @if(auth()->user()->role === 'admin')
                                <td>
                                    <a class="btn btn-sm btn-warning" href="{{ route('tasks.edit', $task->id) }}">Edit</a>
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus tugas ini?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @else
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->description }}</td>
                            <td>
                                @if($task->is_completed)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>
                            <td>
                                {{ $dueDate ? $dueDate->format('d M Y H:i') : '-' }}
                                @if ($daysLeft !== null)
                                    @if ($daysLeft < 0)
                                        <span class="badge bg-dark">❌ Lewat deadline</span>
                                    @elseif ($daysLeft <= 3)
                                        <span class="badge bg-danger">⚠️ Deadline H-{{ $daysLeft }}</span>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @if ($task->status == 'Important')
                                    <span class="badge bg-danger">{{ $task->status }}</span>
                                @elseif ($task->status == 'Medium')
                                    <span class="badge bg-warning text-dark">{{ $task->status }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $task->status }}</span>
                                @endif
                            </td>
                            <td>
                                <a class="btn btn-sm btn-warning" href="{{ route('tasks.edit', $task->id) }}">Edit</a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
