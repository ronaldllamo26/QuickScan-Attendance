@extends('layouts.app')

@section('content')
<div class="page-header">
    <h4>Add Student</h4>
    <p>Register a new student and generate their QR code</p>
</div>

<div class="card" style="max-width: 520px;">
    <div class="card-header">Student Information</div>
    <div class="card-body p-4">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Student ID</label>
                <input type="text" name="student_id" class="form-control" placeholder="e.g. 2024-0001" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Juan Dela Cruz" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Course</label>
                <input type="text" name="course" class="form-control" placeholder="e.g. BSIT" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Year Level</label>
                <select name="year_level" class="form-control" required>
                    <option value="">Select year level</option>
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                </select>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Save & Generate QR</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection