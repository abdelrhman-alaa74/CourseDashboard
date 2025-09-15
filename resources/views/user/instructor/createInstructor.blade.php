@extends('user.createLayout')
@section('head', 'Create Instructor')
@section('main-head', 'Create Instructor')
@section('title', 'Create Instructor')

@section('content')
    <h1 class="mb-4 text-center">Create Instructor</h1>
    <form class="form-floating w-50 mx-auto" method="POST" action="{{ route('instructor.store')}}">
        @csrf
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
            <input type="text" class="form-control" id="instructorName" name="instructorName" placeholder='instructor Name'
                value="{{old('instructorName')}}">
            <label for="instructorName">Name</label>
        </div>
        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="instructorEmail" name="instructorEmail" placeholder='instructor Email'
                value="{{old('instructorEmail')}}">
            <label for="instructorEmail">Email</label>
        </div>
        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="instructorPassword" name="instructorPassword" placeholder='Password'
                value="{{old('instructorPassword')}}">
            <label for="instructorPassword">Password</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="instructorPhone" name="instructorPhone" placeholder='Phone'
                value="{{old('instructorPhone')}}">
            <label for="instructorPhone">Phone</label>
        </div>
        <div class="form-check mb-3">
            @foreach ($courses as $course)
                <input type="checkbox" name="instructorCourses[]" value="{{$course->id}}" id="course-{{$course->id}}"
                    class='form-check-input' {{in_array($course->id, old('instructorCourses', [])) ? "checked" : ""}}>
                <label for="course-{{$course->id}}">{{$course->title}}</label>
                <br>
            @endforeach
        </div>
        <div class="form-floating mb-3">
            <input type="file" name="instructorPhoto" id="instructorPhoto" placeholder="Photo">
        </div>
        <input type="submit" value="Create instructor" class="btn btn-primary w-100 py-3">
    </form>
@endsection