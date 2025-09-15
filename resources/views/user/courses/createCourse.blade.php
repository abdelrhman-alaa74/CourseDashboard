@extends('user.createLayout')
@section('head', 'Create Course')
@section('main-head', 'Create Course')
@section('title', 'Create Course')

@section('content')
    <h1 class="mb-4 text-center">Create Course</h1>
    <form class="form-floating w-50 mx-auto" method="POST" action="{{ route('course.store')}}">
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
            <input type="text" class="form-control" id="courseName" name="courseName" placeholder='Course Name'
                value="{{old('courseName')}}">
            <label for="courseName">Course Name</label>
        </div>
        <div class="form-floating mb-3">
            <textarea class="form-control" id="courseDescription" name="courseDescription" placeholder='Course Description'>{{old('courseDescription')}}</textarea>
            <label for="courseDescription">Course Description</label>
        </div>
            <select class="form-select mb-3" name="courseInstructor" id="courseInstructor">
                    @foreach ($instructors as $instructor)
                    <option class="form-select" value="{{$instructor->id}}">{{$instructor->name}}</option>
                    @endforeach
                </select>
        <div class="form-floating mb-3">
            <input class="form-control" type="text" name="courseSale" id="courseSale" placeholder="Sale">
            <label for="courseSale">Sale</label>
        </div>
        <div class="form-floating mb-3">
            <select name="courseStatus" id="courseStatus" class="form-select">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="archived">Archived</option>
            </select>
            <label for="courseStatus">Status</label>
        </div>
        <input type="submit" value="Create Course" class="btn btn-primary w-100 py-3">
    </form>
@endsection