<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('index', compact('students'));
    }

    public function create()
    {
        return view('admin');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'class_name' => 'required',
            'roll_number' => 'required',
        ]);

        Student::create($request->all());

        return redirect('/')->with('success', 'Student added successfully.');
    }

    public function edit($id)
    {
        $student = Student::find($id);
        return view('edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'class_name' => 'required',
            'roll_number' => 'required',
        ]);

        $student = Student::find($id);
        $student->update($request->all());

        return redirect('/')->with('success', 'Student updated successfully.');
    }

    public function destroy($id)
    {
        $student = Student::find($id);
        $student->delete();
        return redirect('/')->with('success', 'Student deleted successfully.');
    }
}
