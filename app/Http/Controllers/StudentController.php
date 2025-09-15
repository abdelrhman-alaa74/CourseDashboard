<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateStudentRequest;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Mockery\Generator\Method;

class StudentController extends Controller
{
    public function index(){
        Paginator::useBootstrapFive();
        $students = Student::paginate(5);
        return view('user.student.student' , compact('students'));
    }
    public function create(){
        $courses = Course::all();
        return view('user.student.createStudent' , compact('courses'));
    }
    public function store(CreateStudentRequest $request){
        if($request->hasFile('studentPhoto')){
            $path = $request->file('studentPhoto')->store('students', 'public'); 
            $photo = $path;
        }else{
            $photo = null;
        }
        $student = Student::create([
            'name' => $request->studentName,
            'email' => $request->studentEmail,
            'password' => bcrypt($request->studentPassword),
            'phone' => $request->studentPhone,
            'photo' => $photo,
        ]);
        $student->courses()->attach($request->studentCourse);
        if(FacadesAuth::user()->role === 'admin'){
            return redirect()->route('admin.student.index')->with('create', 'Student Created Successfully');
        }
        return redirect()->route('student.index')->with('create', 'Student Created Successfully');
    }
    public function edit($id){
        $student = Student::findOrFail($id);
        $courses = Course::all();
        return view('user.student.editStudent' , compact('student' , 'courses'));
    }
    public function update(CreateStudentRequest $request , $id){
        if($request->hasFile('studentPhoto')){
            $path = $request->file('studentPhoto')->store('students', 'public'); 
            $photo = $path;
        }else{
            $photo = null;
        }
        $student = Student::findOrFail($id);
        $student->update([
            'name' => $request->studentName,
            'email' => $request->studentEmail,
            'password' => bcrypt($request->studentPassword),
            'phone' => $request->studentPhone,
            'photo' => $photo,
        ]);
        $student->courses()->sync($request->studentCourse);
        if(FacadesAuth::user()->role === 'admin'){
            return redirect()->route('admin.student.index')->with('update' , 'Student Updated Successfully');
        }
        return redirect()->route('student.index')->with('update' , 'Student Updated Successfully');
    }
    public function show($id){
        $student = Student::findOrFail($id);
        return view('user.student.showStudent', compact('student'));
    }
    public function delete($id){
        $student = Student::findOrFail($id);
        $student->delete();
        if(FacadesAuth::user()->role === 'admin'){
            return redirect()->route('admin.student.index')->with('delete', 'Student Deleted Successfully');
        }
        return redirect()->route('student.index')->with('delete', 'Student Deleted Successfully');
    }
    public function search(Request $request){
        Paginator::useBootstrapFive();
        $query = $request->input('search');
        $students = Student::where('name', 'LIKE', "%{$query}%")->paginate(5);
        return view('user.student.student', compact('students' ));
    }
}


