@extends('user.createLayout')

@section('title', 'Edit Student')
@section('main-head' , 'Edit Student')
@section('head', 'Edit Student')
@section('content')

    <h1 class="mb-4 text-center">Edit Student</h1>
    <form class="form-floating w-50 mx-auto" method="POST" action="{{ route('student.update', $student->id)}}">
        @csrf
        @method('PUT')
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="studentName" name="studentName" placeholder='Student Name'
                value="{{$student->name}}">
            <label for="studentName">Name</label>
        </div>
        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="studentEmail" name="studentEmail" placeholder='Student Email'
                value="{{$student->email}}">
            <label for="studentEmail">Email</label>
        </div>
        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="studentPassword" name="studentPassword" placeholder='Password'
                value="">
            <label for="studentPassword">Password</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="studentPhone" name="studentPhone" placeholder='Phone'
                value="{{$student->phone}}">
            <label for="studentPhone">Phone</label>
        </div>
        <div class="form-check mb-3">
            @foreach ($courses as $course)
                <input type="checkbox" name="studentCourse[]" value="{{$course->id}}" id="course-{{$course->id}}"
                    class='form-check-input' {{in_array($course->id, $student->courses->pluck('id')->toArray()) ? "checked" : ""}}>
                <label for="course-{{$course->id}}">{{$course->title}}</label>
                <br>
            @endforeach
        </div>
        <div class="form-floating mb-3">
            <input type="file" name="studentPhoto" id="studentPhoto" placeholder="Photo">
        </div>
        <input type="submit" value="Update Student" class="btn btn-info w-100 py-3">
    </form>
@endsection