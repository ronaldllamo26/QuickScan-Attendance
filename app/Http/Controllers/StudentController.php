<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }
public function store(Request $request)
{
    $request->validate([
        'name'       => 'required',
        'student_id' => 'required|unique:students',
        'course'     => 'required',
        'year_level' => 'required|integer',
    ]);

    $student = Student::create($request->all());

    // Generate QR Code as SVG file
    $filename = 'qr_' . $student->student_id . '.svg';
    $path = public_path('qrcodes/' . $filename);

    if (!file_exists(public_path('qrcodes'))) {
        mkdir(public_path('qrcodes'), 0755, true);
    }

    QrCode::format('svg')->size(200)->generate($student->student_id, $path);
    $student->update(['qr_code' => $filename]);

    return redirect()->route('students.index')->with('success', 'Student added with QR Code!');
}
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted!');
    }
}