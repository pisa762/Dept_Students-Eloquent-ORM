<?php

namespace App\Http\Controllers;

use App\Models\Dept;
use App\Models\Student;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    
    public function index()
    {
         $students = Student::with('dept')->get();
         $depts = Dept::all();
        return view('Students.index', compact('students', 'depts'));
    }

    

    
    public function create()
    {
        $depts = Dept::all();
        return view('Students.create', compact('depts'));
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'dept_id' => 'required|exists:_dept,id',
            'image' => 'nullable|image'
        ]);

        if ($request->hasFile('image')) {
            $filename = $request->file('image')->getClientOriginalName();
            $data['image'] = $request->file('image')->storeAs(
                'images',
                $filename,
                'public'
            );
        }

        Student::create($data);
        return redirect()->route('students.index');
    }

    
    
    public function edit(Student $student)
    {
        $depts = Dept::all();
        return view('Students.edit', compact('student', 'depts'));
    }

   
    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'dept_id' => 'required|exists:_dept,id',
            'image' => 'nullable|image'
        ]);
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($student->image) {
                Storage::disk('public')->delete($student->image);
            }
            $filename = $request->file('image')->getClientOriginalName();
            $data['image'] = $request->file('image')->storeAs(
                'images',
                $filename,
                'public'
            );
        }
        $student->update($data);
        return redirect()->route('students.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index');
    }
}
