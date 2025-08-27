<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use App\Models\Subject;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    public function index()
    {
        $lecturers = Lecturer::with('subject')->get();
        return view('lecturer.index', compact('lecturers'));
    }

    public function create()
    {
        return view('lecturer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'lecturer_name' => 'required|string|max:255',
        ]);

        Lecturer::create($request->all());
        return redirect()->route('lecturers.index')->with('success', 'Lecturer created successfully');
    }

    public function show($id)
    {
        $lecturer = Lecturer::with('subject')->findOrFail($id);
        return view('lecturer.show', compact('lecturer'));
    }

    public function edit($id)
    {
        $lecturer = Lecturer::findOrFail($id);
        return view('lecturer.edit', compact('lecturer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'lecturer_name' => 'required|string|max:255',
        ]);

        $lecturer = Lecturer::findOrFail($id);
        $lecturer->update($request->all());

        return redirect()->route('lecturers.index')->with('success', 'Lecturer updated successfully');
    }

    public function destroy($id)
    {
        $lecturer = Lecturer::findOrFail($id);
        $lecturer->delete();

        return redirect()->route('lecturers.index')->with('success', 'Lecturer deleted successfully');
    }
}
