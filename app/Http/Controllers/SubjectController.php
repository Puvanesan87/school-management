<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Lecturer;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('lecturer')->get();
        return view('subject.index', compact('subjects'));
    }

    public function create()
    {
        $lecturers = Lecturer::all();
        return view('subject.create', compact('lecturers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_name' => 'required|string|max:255',
            'lecturer_id' => 'required|unique:subjects,lecturer_id',
        ]);

        Subject::create($request->all());
        return redirect()->route('subjects.index')->with('success', 'Subject created successfully');
    }

    public function show($id)
    {
        $subject = Subject::with('lecturer')->findOrFail($id);
        return view('subject.show', compact('subject'));
    }

    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        $lecturers = Lecturer::all();
        return view('subject.edit', compact('subject', 'lecturers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'subject_name' => 'required|string|max:255',
            'lecturer_id' => 'required|unique:subjects,lecturer_id,' . $id . ',subject_id',
        ]);

        $subject = Subject::findOrFail($id);
        $subject->update($request->all());

        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully');
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully');
    }
}
