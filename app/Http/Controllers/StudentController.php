<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Lecturer;
use App\Models\Subject;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['lecturers', 'subjects'])->get();
        return view('student.index', compact('students'));
    }

    public function create()
    {
        $lecturers = Lecturer::all();
        $subjects = Subject::all();
        return view('student.create', compact('lecturers', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'lecturer_ids' => 'required|array',
            'subject_ids' => 'required|array',
        ]);

        $student = Student::create([
            'student_name' => $request->student_name,
        ]);

        $student->lecturers()->attach($request->lecturer_ids);
        $student->subjects()->attach($request->subject_ids);

        return redirect()->route('students.index')->with('success', 'Student created successfully');
    }

    public function show($id)
    {
        $student = Student::with(['lecturers', 'subjects'])->findOrFail($id);
        return view('student.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $lecturers = Lecturer::all();
        $subjects = Subject::all();
        return view('student.edit', compact('student', 'lecturers', 'subjects'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'lecturer_ids' => 'required|array',
            'subject_ids' => 'required|array',
        ]);

        $student = Student::findOrFail($id);
        $student->update([
            'student_name' => $request->student_name,
        ]);

        $student->lecturers()->sync($request->lecturer_ids);
        $student->subjects()->sync($request->subject_ids);

        return redirect()->route('students.index')->with('success', 'Student updated successfully');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->lecturers()->detach();
        $student->subjects()->detach();
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully');
    }
}
