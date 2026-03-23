<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $date = request('date', today()->toDateString());
        $attendances = Attendance::with('student')->whereDate('date', $date)->get();
        $students = Student::all();
        return view('attendance.index', compact('attendances', 'students', 'date'));
    }

    public function scan()
    {
        return view('attendance.scan');
    }

    public function store(Request $request)
    {
        $request->validate(['student_id' => 'required']);

        $student = Student::where('student_id', $request->student_id)->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found!']);
        }

        $existing = Attendance::where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        if ($existing) {
            return response()->json(['success' => false, 'message' => $student->name . ' already marked present today!']);
        }

        Attendance::create([
            'student_id' => $student->id,
            'date'       => today(),
            'status'     => 'present',
        ]);

        return response()->json(['success' => true, 'message' => $student->name . ' marked present!']);
    }
}