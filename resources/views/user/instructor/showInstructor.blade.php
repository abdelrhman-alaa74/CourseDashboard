@extends('user.indexLayout')
@section('title', 'Instructors')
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
            <h1>Instructor Information</h1>
            <div class="mt-5 bg-light p-3 text-black text-start">
                <p class="fs-3"><span class="fw-bold">Instructor Name : </span><span class="">{{$instructor->name}}</span></p>
                <p class="fs-3"><span class="fw-bold">Instructor Email : </span><span class="">{{$instructor->email}}</span></p>
                <p class="fs-3"><span class="fw-bold">Instructor phone : </span><span class="">{{$instructor->phone}}</span></p>
                <p class="fs-3"><span class="fw-bold">Instructor photo : </span><span
                        class="">{{$instructor->photo === null ? "No Photo to Show" : $instructor->photo}}</span></p>
                @if(auth()->user()->role === 'admin')
                <a href="{{route('admin.instructor.index')}}" class="btn btn-info p-3 py-2">Back To Main Page</a>
                @else
                <a href="{{route('instructor.index')}}" class="btn btn-info p-3 py-2">Back To Main Page</a>
                @endif
            </div>
        </div>
@endsection