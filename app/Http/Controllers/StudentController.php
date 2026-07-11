<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = Student::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('student_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('course', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%") ;
                });
            })
            ->latest()
            ->paginate(10)
            ->appends($request->only('search'));

        $activityLogs = ActivityLog::latest()->take(10)->get();

        return view('students.index', compact('students', 'activityLogs', 'search'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_number' => 'required|unique:students',
            'first_name' => 'required',
            'last_name' => 'required',
            'course' => 'required',
            'year_level' => 'required',
            'email' => 'required|email|unique:students',
        ]);

        $student = Student::create($request->all());

        ActivityLog::create([
            'event' => 'created',
            'subject_type' => Student::class,
            'subject_id' => $student->id,
            'description' => 'Created student '.$student->first_name.' '.$student->last_name,
            'causer_type' => Auth::check() ? get_class(Auth::user()) : null,
            'causer_id' => Auth::id(),
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'student_number' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'course' => 'required',
            'year_level' => 'required',
            'email' => 'required|email',
        ]);

        $student->update($request->all());

        ActivityLog::create([
            'event' => 'updated',
            'subject_type' => Student::class,
            'subject_id' => $student->id,
            'description' => 'Updated student '.$student->first_name.' '.$student->last_name,
            'causer_type' => Auth::check() ? get_class(Auth::user()) : null,
            'causer_id' => Auth::id(),
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        ActivityLog::create([
            'event' => 'deleted',
            'subject_type' => Student::class,
            'subject_id' => $student->id,
            'description' => 'Deleted student '.$student->first_name.' '.$student->last_name,
            'causer_type' => Auth::check() ? get_class(Auth::user()) : null,
            'causer_id' => Auth::id(),
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
