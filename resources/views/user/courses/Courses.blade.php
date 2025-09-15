@extends('user.indexLayout')
@section('title', 'Courses')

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
                        <h1 class="m-0 text-dark">Starter Page</h1>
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
        <div class="px-3" style="min-height:calc(100vh - 187px)">
            @if (session()->get('create'))
                <div class="alert alert-success">
                    <p>{{session()->get('create')}}</p>
                </div>
            @elseif (session()->get('update'))
                <div class="alert alert-success">
                    <p>{{session()->get('update')}}</p>
                </div>
            @elseif (session()->get('delete'))
                <div class="alert alert-danger">
                    <p>{{session()->get('delete')}}</p>
                </div>

            @endif
        <div class="d-flex justify-content-between align-items-center">
            @if(auth()->user()->role === 'admin')
                <div class="mb-3 mx-2">
                    <a href="{{route('course.create')}}" class="btn btn-success">Create Course</a>
                </div>
            @endif
            <!-- SEARCH FORM -->
            @if (auth()->user()->role === 'admin')
            <div class="mb-2">
                <form class="form-floating ml-3" action="{{route('admin.course.search')}}" method="GET">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar" name="search" value="{{request()->input('search')}}" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-navbar" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @else
                <div class="mb-2">
                    <form class="form-floating ml-3" action="{{route('course.search')}}" method="GET">
                        <div class="input-group input-group-sm">
                            <input class="form-control form-control-navbar" type="search" name="search" value="{{request()->input('search')}}" placeholder="Search" aria-label="Search">
                            <div class="input-group-append">
                                <button class="btn btn-navbar" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
            <table class="table table-bordered text-center">
                <tr>
                    <th>{{ __('table.ID') }}</th>
                    <th>{{ __('table.Name') }}</th>
                    <th>{{ __('table.Description') }}</th>
                    <th>{{ __('table.Instructor') }}</th>
                    <th>{{ __('table.Payment') }}</th>
                    <th>{{ __('table.Status') }}</th>
                    @if(auth()->user()->role === 'admin')
                    <th>{{ __('table.Action') }}</th>
                    @endif
                </tr>
                @foreach ($courses as $course)
                    <tr>
                        <td>{{$course->id}}</td>
                        <td>{{$course->title}}</td>
                        <td>{{$course->description}}</td>
                        <td><span class="badge badge-info p-2">{{$course->instructor->name}}</span></td>
                        <td><span class="badge badge-danger">{{$course->payment}}$</span></td>
                        <td>{{$course->status}}$</td>
                        @if(auth()->user()->role === 'admin')
                        <td>
                            <a href="{{route('course.edit', $course->id)}}" class="btn btn-primary">Edit</a> |
                            <a href="{{route('course.show', $course->id)}}" class="btn btn-info">Info</a> |
                            <form action="{{route('course.delete', $course->id)}}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                @endforeach
            </table>
            <div class="mt-3">
                {{ $courses->links() }}
            </div>
        </div>
@endsection