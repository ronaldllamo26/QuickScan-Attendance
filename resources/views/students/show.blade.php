@extends('layouts.app')

@section('content')
<div class="page-header">
    <h4>QR Code</h4>
    <p>Student QR code for attendance scanning</p>
</div>

<div class="card" style="max-width: 400px;">
    <div class="card-header">{{ $student->name }}</div>
    <div class="card-body text-center p-4">
        <p class="text-muted mb-1" style="font-size:0.85rem;">{{ $student->student_id }}</p>
        <p class="text-muted mb-3" style="font-size:0.85rem;">{{ $student->course }} — Year {{ $student->year_level }}</p>

        <td>
    @if($student->qr_code)
        <img src="{{ asset('qrcodes/' . $student->qr_code) }}" width="50">
    @endif
</td>

        <p class="text-muted" style="font-size:0.8rem;">Present this QR code during attendance scanning</p>
        <a href="{{ route('students.index') }}" class="btn btn-secondary mt-2">Back to Students</a>
    </div>
</div>
@endsection