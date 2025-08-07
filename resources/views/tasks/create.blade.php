@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Add New Task</h1>

    {{-- Menampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Task --}}
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        {{-- Title --}}
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        {{-- Deadline --}}
        <div class="mb-3">
            <label class="form-label">Deadline</label>
            <input type="date" name="deadline" class="form-control" required>
        </div>

        {{-- Status (Prioritas) --}}
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="penting sekali">Penting Sekali</option>
                <option value="menengah">Menengah</option>
                <option value="tidak harus">Tidak Harus</option>
            </select>
        </div>

        {{-- Checkbox Selesai (Opsional, bisa ditambahkan nanti via edit) --}}
        {{-- 
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_completed" value="1">
            <label class="form-check-label">Completed</label>
        </div>
        --}}

        {{-- Tombol --}}
        <button type="submit" class="btn btn-success">Save Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
