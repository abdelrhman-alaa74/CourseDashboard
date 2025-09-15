@extends('user.indexLayout')
@section('title', 'Students')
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
                                <li class="breadcrumb-item active">Starter Page</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
    <div class="container mt-5 text-center w-75 mx-auto" style="min-height:calc(100vh - 235px)">
        <h1>Student Information</h1>
        <div class="mt-5 bg-light p-3 text-black text-start">
            <p class="fs-3"><span class="fw-bold">Student Name : </span><span class="">{{$student->name}}</span></p>
            <p class="fs-3"><span class="fw-bold">Student Email : </span><span class="">{{$student->email}}</span></p>
            <p class="fs-3"><span class="fw-bold">Student phone : </span><span class="">{{$student->phone}}</span></p>
            <p class="fs-3"><span class="fw-bold">Student photo : </span><span class="">{{$student->photo === null ? "No Photo to Show" : $student->photo}}</span></p>
            @if(auth()->user()->role === 'admin')
            <a href="{{route('admin.student.index')}}" class="btn btn-info p-3 py-2">Back To Main Page</a>
            @else
            <a href="{{route('student.index')}}" class="btn btn-info p-3 py-2">Back To Main Page</a>
            @endif
        </div>
    </div>
@endsection