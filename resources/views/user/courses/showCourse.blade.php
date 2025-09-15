@extends('user.indexLayout')
@section('title', 'Courses Information')
@section('content')
    @include('user.include.navbar')

    @include('user.include.sidebar')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">Information Page</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Information Page</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <div class="container mt-5 text-center w-75 mx-auto" style="min-height:calc(100vh - 235px)">
            <h1>Course Information</h1>
            <div class="mt-5 bg-light p-3 text-black text-start">
                <p class="fs-3"><span class="fw-bold">Course Name : </span><span class="">{{$course->title}}</span>
                </p>
                <p class="fs-3"><span class="fw-bold">Course Description : </span><span class="">{{$course->description}}</span>
                </p>
                <p class="fs-3"><span class="fw-bold">Course Instructor : </span><span class="">{{$course->instructor->name}}</span>
                </p>
                <p class="fs-3"><span class="fw-bold">Course Payment : </span><span class="">{{$course->payment}}$</span>
                </p>
                <p class="fs-3"><span class="fw-bold">Course Status : </span><span class="">{{$course->status}}</span>
                </p>
                @if(auth()->user()->role === 'admin')
                <a href="{{route('admin.course.index')}}" class="btn btn-info p-3 py-2">Back To Main Page</a>
                @else
                <a href="{{route('course.index')}}" class="btn btn-info p-3 py-2">Back To Main Page</a>
                @endif
            </div>
        </div>
@endsection