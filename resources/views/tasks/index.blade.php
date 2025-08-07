@extends('layouts.app')

@section('content')
    <h1 class="mb-4">My To-Do List</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('tasks.index') }}" class="mb-4 row g-3">
        <div class="col-md-4">
            <label>Status:</label>
            <select name="status" class="form-select">
                <option value="">-- All Status --</option>
                <option value="penting sekali" {{ request('status') == 'penting sekali' ? 'selected' : '' }}>Penting Sekali</option>
                <option value="menengah" {{ request('status') == 'menengah' ? 'selected' : '' }}>Menengah</option>
                <option value="tidak harus" {{ request('status') == 'tidak harus' ? 'selected' : '' }}>Tidak Harus</option>
            </select>
        </div>
        <div class="col-md-4 align-self-end">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="deadline_3_days" value="1"
                    {{ request('deadline_3_days') ? 'checked' : '' }}>
                <label class="form-check-label">Show tasks due in 3 days or less</label>
            </div>
        </div>
        <div class="col-md-4 align-self-end d-flex gap-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    @if ($tasks->isEmpty())
        <p>No tasks found. <a href="{{ route('tasks.create') }}">Add one!</a></p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Completed</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->description }}</td>
                        <td>{{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-info text-dark">{{ ucfirst($task->status) }}</span>
                        </td>
                        <td>
                            @if($task->is_completed)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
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
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
