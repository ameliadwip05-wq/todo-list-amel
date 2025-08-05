@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Edit Task</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $task->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" required>{{ old('description', $task->description) }}</textarea>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_completed" class="form-check-input" id="is_completed"
            {{ old('is_completed', $task->is_completed) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_completed">Completed</label>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="Important" {{ old('status', $task->status) == 'Important' ? 'selected' : '' }}>Important</option>
                <option value="Medium" {{ old('status', $task->status) == 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="Biasa aja" {{ old('status', $task->status) == 'Biasa aja' ? 'selected' : '' }}>Biasa aja</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="due_date" class="form-label">Due Date</label>
            <input type="datetime-local" name="due_date" class="form-control"
            value="{{ old('due_date', $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d\TH:i') : '') }}">
        </div>

        <!-- Assign To -->
        <div class="mb-3">
            <label for="assigned_to" class="form-label">Assign To</label>
            <select class="form-control" name="assigned_to" id="assigned_to">
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
            @endforeach
        </select>
    </div>


        <button type="submit" class="btn btn-success">Update Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
