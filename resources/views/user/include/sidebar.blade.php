<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <img src="{{asset('admin/dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Dr.Technology</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            @if (auth()->user()->role == 'admin')
            <div class="image">
                <img src="{{asset('admin/dist/img/me1.jpg')}}" style="width: 40px; height: 40px;"
                    class="img-circle elevation-2" alt="User Image">
            </div>                
            @endif
            <div class="info">
                <a href="#" class="d-block">{{auth()->user()->name}}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        @if(auth()->user()->role === 'admin')
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a href="{{route('user.dashboard')}}"
                        class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                    <!-- Students -->
                    <li class="nav-item">
                        <a href="{{route('admin.student.index')}}"
                        class="nav-link {{ request()->routeIs('admin.student.*') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                            <p>Students</p>
                        </a>
                    </li>

                    <!-- Instructors -->
                    <li class="nav-item">
                        <a href="{{route('admin.instructor.index')}}"
                            class="nav-link {{ request()->routeIs('admin.instructor.*') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Instructors</p>
                        </a>
                    </li>

                    <!-- Courses -->
                    <li class="nav-item">
                        <a href="{{route('admin.course.index')}}"
                        class="nav-link {{ request()->routeIs('admin.course.*') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Courses</p>
                        </a>
                    </li>
                    <!-- Example simple link -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-th"></i>
                            <p>
                                Simple Link
                                <span class="right badge badge-danger">New</span>
                            </p>
                        </a>
                    </li>
                </ul>
            </nav>
        @else
            <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-item">
                <a href="{{route('student.index')}}" class="nav-link {{ request()->routeIs('student.*') ? 'active' : '' }}">
                    <i class="far fa-circle nav-icon"></i>
                        <p>Students</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('course.index')}}" class="nav-link {{ request()->routeIs('course.*') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Courses</p>
                    </a>
                </li>
            </ul>
        </nav>
        @endif
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>