<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Pagination\Paginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index(){
        Paginator::useBootstrapFive();
        $courses = Course::paginate(5);
        return view('user.courses.courses',compact('courses'));
    }
    public function create(){
        $instructors = Instructor::all();
        return view('user.courses.createCourse' , compact('instructors'));
    }
    public function store(CourseRequest $request){
        $course = Course::create([
            'title' => $request->courseName,
            'description' => $request->courseDescription,
            'instructor_id' => $request->courseInstructor,
            'payment' => $request->courseSale,
            'status' => $request->courseStatus
        ]);
        if(Auth::user()->role === 'admin'){
            return redirect()->route('admin.course.index')->with('create', 'Course Created Successfully');
        }
        return redirect()->route('course.index')->with('create', 'Course Created Successfully');
    }
    public function edit($id){
        $course = Course::findOrFail($id);
        return view('user.courses.editCourse', compact('course', 'instructors'));
    }
    public function update($id, CourseRequest $request){
        $course = Course::findOrFail($id);
        $course->update([
            'title' => $request->courseName,
            'description' => $request->courseDescription,
            'instructor_id' => $request->courseInstructor,
            'payment'=> $request->courseSale,
            'status'=> $request->courseStatus
        ]);
        if(Auth::user()->role === 'admin'){
            return redirect()->route('admin.course.index')->with('edit', 'Course Edited successfully');
        }
        return redirect()->route('course.index')->with('edit', 'Course Edited successfully');
    }
    public function show($id){
        $course = Course::findOrFail($id);
        return view('user.courses.showCourse', compact('course'));
    }
    public function delete($id){
        $course = Course::findOrFail($id);
        $course->delete();
        if(Auth::user()->role === 'admin'){
            return redirect()->route('admin.course.index')->with('delete', 'Course Deleted successfully');
        }
        return redirect()->route('course.index')->with('delete', 'Course Deleted successfully');
    }
    public function search(Request $request){
        Paginator::useBootstrapFive();
        $query = $request->input('search');
        $courses = Course::where('title', 'LIKE', '%' . $query . '%')->paginate(5);
        return view('user.courses.courses', compact('courses'));
    }
}




