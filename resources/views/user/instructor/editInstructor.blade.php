@extends('user.createLayout')

@section('title', 'Edit Instructor')
@section('main-head', 'Edit Instructor')
@section('head', 'Edit Instructor')
@section('content')

    <h1 class="mb-4 text-center">Edit Instructor</h1>
    <form class="form-floating w-50 mx-auto" method="POST" action="{{ route('instructor.update', $instructor->id)}}">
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
            <input type="text" class="form-control" id="instructorName" name="instructorName" placeholder='instructor Name'
                value="{{$instructor->name}}">
            <label for="instructorName">Name</label>
        </div>
        <div class="form-floating mb-3">
            <input type="email" class="form-control" id="instructorEmail" name="instructorEmail" placeholder='instructor Email'
                value="{{$instructor->email}}">
            <label for="instructorEmail">Email</label>
        </div>
        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="instructorPassword" name="instructorPassword" placeholder='Password'
                value="">
            <label for="instructorPassword">Password</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="instructorPhone" name="instructorPhone" placeholder='Phone'
                value="{{$instructor->phone}}">
            <label for="instructorPhone">Phone</label>
        </div>
        <div class="form-check mb-3">
            @foreach ($courses as $course)
                <input type="checkbox" name="instructorCourses[]" value="{{$course->id}}" id="course-{{$course->id}}"
                    class='form-check-input' {{in_array($course->id, $instructor->courses->pluck('id')->toArray()) ? "checked" : ""}}>
                <label for="course-{{$course->id}}">{{$course->title}}</label>
                <br>
            @endforeach 
        </div>
        <div class="form-floating mb-3">
            <input type="file" name="instructorPhoto" id="instructorPhoto" placeholder="Photo">
        </div>
        <input type="submit" value="Update instructor" class="btn btn-info w-100 py-3">
    </form>
@endsection