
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
                @if (auth()->user()->role === 'admin')
                    <div class="mb-3 mx-2">
                        <a href="{{route('student.create')}}" class="btn btn-success">Create Student</a>
                    </div>
                @endif
                <!-- SEARCH FORM -->
                @if(auth()->user()->role === 'admin')
                <div class="mb-2">
                    <form class="form-floating ml-3" action="{{route('admin.student.search')}}" method="GET">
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
                @else
                <div class="mb-2">
                    <form class="form-floating ml-3" action="{{route('student.search')}}" method="GET">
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
                @endif
            </div>
            @if(isset($students))
                <table class="table table-bordered text-center">
                    <tr>
                        <th>{{ __('table.ID') }}</th>
                        <th>{{ __('table.Name') }}</th>
                        <th>{{ __('table.Photo') }}</th>
                        <th>{{ __('table.Phone') }}</th>
                        <th>{{ __('table.email') }}</th>
                        <th>{{ __('table.Courses') }}</th>
                        @if (auth()->user()->role === 'admin')
                            <th>{{ __('table.Action') }}</th>
                        @endif
                    </tr>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{$student->id}}</td>
                            <td>{{$student->name}}</td>
                            <td><img src="{{$student->photo}}" alt=""></td>
                            <td>{{$student->phone}}</td>
                            <td>{{$student->email}}</td>
                            <td>
                                @foreach ($student->courses as $course)
                                    <span class="badge badge-info">{{$course->title}}</span>
                                    @if ($course != $student->courses->last())
                                        |
                                    @endif
                                @endforeach
                            </td>
                            @if(auth()->user()->role === 'admin')
                            <td>
                                <a href="{{route('student.edit', $student->id)}}" class="btn btn-primary">Edit</a> |
                                <a href="{{route('student.show', $student->id)}}" class="btn btn-info">Info</a> |
                                <form action="{{route('student.delete', $student->id)}}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                    @endforeach
                </table>
            @else
                <h3 class="text-center text-danger">No Student Found</h3>
                @endif
                <div class="mt-3">
                    {{$students->links()}}
                </div>
        </div>
@endsection