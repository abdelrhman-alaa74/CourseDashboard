<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstructorRequest;
use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Pagination\Paginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstructorController extends Controller
{
    public function index(){
        Paginator::useBootstrapFive();
        $instructors = Instructor::paginate(5);
        return view('user.instructor.instructors' , compact('instructors'));
    }
        public function create(){
        $courses = Course::all();
        return view('user.instructor.createInstructor' , compact('courses'));
    }
        public function store(InstructorRequest $request){
        if($request->hasFile('instructorPhoto')){
            $path = $request->file('instructorPhoto')->store('instructors', 'public'); 
            $photo = $path;
        }else{
            $photo = null;
        }
        $instructor = Instructor::create([
            'name' => $request->instructorName,
            'email' => $request->instructorEmail,
            'password' => bcrypt($request->instructorPassword),
            'phone' => $request->instructorPhone,
            'photo' => $photo,
        ]);        
    if ($request->has('instructorCourses')) {
        Course::whereIn('id', $request->instructorCourses)
            ->update(['instructor_id' => $instructor->id]);
    }
    if(Auth::user()->role === 'admin'){
            return redirect()->route('admin.instructor.index')->with('create', 'Instructor Created Successfully');
        }
        return redirect()->route('instructor.index')->with('create', 'Instructor Created Successfully');
    }
    public function edit($id){
        $instructor = Instructor::findOrFail($id);
        $courses = Course::all();
        return view('user.instructor.editInstructor' , compact('instructor' , 'courses'));
    }
    public function update(InstructorRequest $request , $id){
        if($request->hasFile('instructorPhoto')){
            $path = $request->file('instructorPhoto')->store('instructors', 'public'); 
            $photo = $path;
        }else{
            $photo = null;
        }
        $instructor = Instructor::findOrFail($id);
        $instructor->update([
            'name' => $request->instructorName,
            'email' => $request->instructorEmail,
            'password' => bcrypt($request->instructorPassword),
            'phone' => $request->instructorPhone,
            'photo' => $photo,
        ]);
    Course::where('instructor_id', $instructor->id)->update(['instructor_id' => null]);
    Course::where('id', $request->instructorCourses)
        ->update(['instructor_id' => $instructor->id]);

    if(Auth::user()->role === 'admin'){
        return redirect()->route('admin.instructor.index')->with('update' , 'Instructor Updated Successfully');
    }
        return redirect()->route('instructor.index')->with('update' , 'Instructor Updated Successfully');
    }
    public function show($id){
        $instructor = Instructor::findOrFail($id);
        return view('user.instructor.showInstructor', compact('instructor'));
    }
    public function delete($id){
        $instructor = Instructor::findOrFail($id);
        $instructor->delete();
    if(Auth::user()->role === 'admin'){
        return redirect()->route('admin.instructor.index')->with('delete', 'Instructor Deleted Successfully');
    }
        return redirect()->route('instructor.index')->with('delete', 'Instructor Deleted Successfully');
    }
    public function search(Request $request){
        Paginator::useBootstrapFive();
        $query = $request->input('search');
        $instructors = Instructor::where('name', 'LIKE', '%' . $query . '%')->paginate(5);
        return view('user.instructor.instructors', compact('instructors'));
    }
}
