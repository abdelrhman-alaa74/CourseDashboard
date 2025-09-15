@extends('user.createLayout')
@section('head', 'Edit Course')
@section('main-head', 'Edit Course')
@section('title', 'Edit Course')

@section('content')
    <h1 class="mb-4 text-center">Edit Course</h1>
    <form class="form-floating w-50 mx-auto" method="POST" action="{{ route('course.update', $course->id)}}">
        @csrf
        @method("Put")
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
            <input type="text" class="form-control" id="courseName" name="courseName" placeholder='Course Name'
                value="{{$course->title}}">
            <label for="courseName">Course Name</label>
        </div>
        <div class="form-floating mb-3">
            <textarea class="form-control" id="courseDescription" name="courseDescription"
                placeholder='Course Description'>{{$course->description}}</textarea>
            <label for="courseDescription">Course Description</label>
        </div>
        <select class="form-select mb-3" name="courseInstructor" id="courseInstructor">
            @foreach ($instructors as $instructor)
                <option class="form-select" {{ $course->instructor_id === $instructor->id ? 'selected' : "" }} value="{{$instructor->id}}">{{$instructor->name}}</option>
            @endforeach
        </select>
        <div class="form-floating mb-3">
            <input class="form-control" type="text" name="courseSale" id="courseSale" placeholder="Sale" value="{{$course->payment}}">
            <label for="courseSale">Sale</label>
        </div>
        <div class="form-floating mb-3">
            <select name="courseStatus" id="courseStatus" class="form-select">
                <option {{ $course->status === 'draft' ? 'selected' : "" }} value="draft">Draft</option>
                <option {{ $course->status === 'published' ? 'selected' : "" }} value="published">Published</option>
                <option {{ $course->status === 'archived' ? 'selected' : "" }} value="archived">Archived</option>
            </select>
            <label for="courseStatus">Status</label>
        </div>
        <input type="submit" value="Create Course" class="btn btn-primary w-100 py-3">
    </form>
@endsection