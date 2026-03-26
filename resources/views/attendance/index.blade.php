@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4>Attendance Records</h4>
        <p>View daily attendance — present and absent students</p>
    </div>
    <a href="{{ route('attendance.scan') }}" class="btn btn-primary">Scan Now</a>
</div>

<!-- Date filter -->
<form method="GET" class="d-flex gap-2 mb-4" style="max-width: 300px;">
    <input type="date" name="date" class="form-control" value="{{ $date }}">
    <button type="submit" class="btn btn-primary">Filter</button>
</form>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total Students</div>
            <div class="stat-value">{{ $students->count() }}</div>
            <div class="stat-sub">Registered</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Present</div>
            <div class="stat-value" style="color: #198754;">{{ count($attendances) }}</div>
            <div class="stat-sub">{{ $date }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Absent</div>
            @php
                $presentIds = $attendances->pluck('student_id')->toArray();
                $absentStudents = $students->whereNotIn('id', $presentIds);
            @endphp
            <div class="stat-value" style="color: #dc3545;">{{ count($absentStudents) }}</div>
            <div class="stat-sub">{{ $date }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Attendance Rate</div>
            <div class="stat-value">
                {{ $students->count() > 0 ? round((count($attendances) / $students->count()) * 100) : 0 }}%
            </div>
            <div class="stat-sub">For this date</div>
        </div>
    </div>
</div>

<!-- Present -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Present</span>
        <span class="badge bg-success">{{ count($attendances) }}</span>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Year Level</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->student->student_id }}</td>
                    <td>{{ $attendance->student->name }}</td>
                    <td>{{ $attendance->student->course }}</td>
                    <td>Year {{ $attendance->student->year_level }}</td>
                    <td>{{ $attendance->created_at->format('h:i A') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No attendance recorded for this date.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Absent -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Absent</span>
        <span class="badge bg-danger">{{ count($absentStudents) }}</span>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Year Level</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absentStudents as $student)
                <tr>
                    <td>{{ $student->student_id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->course }}</td>
                    <td>Year {{ $student->year_level }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">All students are present!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection