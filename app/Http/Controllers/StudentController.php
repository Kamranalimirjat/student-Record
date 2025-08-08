<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Show list of students with search & pagination
    public function index(Request $request)
    {
        $search = $request->query('search');

        $students = Student::when($search, function($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('roll_number', 'like', "%{$search}%");
        })->paginate(5);

        return view('students.index', compact('students', 'search'));
    }

    // Show form to add new student
    public function create()
    {
        return view('students.create');
    }

    // Store new student in database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'roll_number' => 'required|unique:students',
            'class' => 'required',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    // Show form to edit student
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Update existing student
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'roll_number' => 'required|unique:students,roll_number,' . $student->id,
            'class' => 'required',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    // Delete a student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
