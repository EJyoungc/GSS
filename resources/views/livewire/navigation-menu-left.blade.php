<aside class="main-sidebar sidebar-dark-primary {{ Auth::user()->role == "admin" ? '' : (Auth::user()->role == "staff" ? 'bg-purple' : (Auth::user()->role == "normal" ? 'bg-info' : '')) }}  elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light">ARET</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="{{ route('profile.show') }}" class="d-block">{{ Auth::user()->name }} <span class="badge bg-green">{{ Auth::user()->role }}</span> </a>

            </div>
        </div>

        <!-- SidebarSearch Form -->
        {{-- <li class="nav-header">Academic Session</li> --}}
        <div class="form-inline">
            {{-- <livewire:components.academic-year-select /> --}}

        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                   with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="nav-icon ti ti-dashboard"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('farms') }}" class="nav-link">
                        <i class="nav-icon fas fa-tractor"></i>
                        <p>
                            Farms
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('crops') }}" class="nav-link">
                        <i class="nav-icon fas fa-seedling"></i>
                        <p>
                            Crops
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('devices') }}" class="nav-link">
                        <i class="nav-icon fas fa-microchip"></i>
                        <p>
                            Devices
                        </p>
                    </a>
                </li>



                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" id="logout">
                        @csrf
                    </form>
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout').submit();" class="nav-link">
                        <i class="nav-icon ti ti-logout text-danger "></i>
                        <p class="text-danger">
                            Logout
                        </p>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
