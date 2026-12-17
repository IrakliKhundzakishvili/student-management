@extends('layouts.app')

@section('content')
    <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Add Student</a>
    <form method="GET" action="{{ route('students.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <select name="course" class="form-select">
                <option value="">All courses</option>
                @foreach ($courses as $course)
                    <option value="{{ $course }}" {{ request('course') == $course ? 'selected' : '' }}>{{ $course }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-auto">
            <select name="sort" class="form-select">
                <option value="full_name" {{ request('sort') != 'course' ? 'selected' : '' }}>Sort by name</option>
                <option value="course" {{ request('sort') == 'course' ? 'selected' : '' }}>Sort by course</option>
            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-secondary">Apply</button>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>


    <table class="table table-striped">
        <thead>
            <tr>
                <th>Student No.</th>
                <th>Full Name</th>
                <th>Date of Birth</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->student_number }}</td>
                    <td>{{ $student->full_name }}</td>
                    <td>{{ $student->date_of_birth }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->course }}</td>
                    <td>
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this student?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No students yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection