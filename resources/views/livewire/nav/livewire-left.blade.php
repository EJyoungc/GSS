<div>
    <aside class="main-sidebar sidebar-dark-primary bg-purple elevation-4">
        <!-- Brand Logo -->
        <a href="{{ route('dashboard') }}" class="brand-link text-center">
          {{-- <img src="../../dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
          <span class="brand-text  font-weight-light ">GSS</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
          <!-- Sidebar user (optional) -->
          <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
              <img src="{{ Auth::user()->profile_photo_url }}" width="60" height="60" class="rounded-circle" alt="{{ Auth::user()->name }}">
            </div>
            <div class="info">
              <a href="{{ route('profile.show') }}" class="d-block text-capitalize ">{{ Auth::user()->name }}  </a>
              <span class="badge bg-success text-capitalize  " >{{ Auth::user()->role }}</span>
            </div>
          </div>

          <!-- SidebarSearch Form -->
          {{-- <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
              <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-sidebar">
                  <i class="fas fa-search fa-fw"></i>
                </button>
              </div>
            </div>
          </div> --}}

          {{-- @if(Auth::user()->role == "admin") --}}
                    <!-- Sidebar Menu -->
                    <nav class="mt-2">
                      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Dashboard -->
                        <li class="nav-item">
                          <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Advanced Dashboard</p>
                          </a>
                        </li>

                        <li class="nav-header">Farm Management</li>
                        <li class="nav-item">
                          <a href="{{ route('farms') }}" class="nav-link {{ request()->routeIs('farms*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tractor"></i>
                            <p>Farms</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('farm-crops') }}" class="nav-link {{ request()->routeIs('farm-crops*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-seedling"></i>
                            <p>Crop Cycles</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('crops') }}" class="nav-link {{ request()->routeIs('crops') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-leaf"></i>
                            <p>Crop Types</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('devices') }}" class="nav-link {{ request()->routeIs('devices*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-microchip"></i>
                            <p>Devices</p>
                          </a>
                        </li>

                        <li class="nav-header">Analytics & Insights</li>
                        <li class="nav-item">
                          <a href="{{ route('analytics.farms') }}" class="nav-link {{ request()->routeIs('analytics.farms*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>Farm Analytics</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('telemetry.history') }}" class="nav-link {{ request()->routeIs('telemetry.history*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Telemetry History</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('analytics.crops') }}" class="nav-link {{ request()->routeIs('analytics.crops*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-pie"></i>
                            <p>Crop Performance</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('reports') }}" class="nav-link {{ request()->routeIs('reports*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>Reports & Exports</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('reports.season-comparison') }}" class="nav-link {{ request()->routeIs('reports.season-comparison*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-balance-scale"></i>
                            <p>Season Comparison</p>
                          </a>
                        </li>

                        <li class="nav-header">Operations & Control</li>
                        <li class="nav-item">
                          <a href="{{ route('sensor-rules') }}" class="nav-link {{ request()->routeIs('sensor-rules*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-brain"></i>
                            <p>Sensor Rules</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('automation-rules') }}" class="nav-link {{ request()->routeIs('automation-rules*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-robot"></i>
                            <p>Automation Rules</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('actuators') }}" class="nav-link {{ request()->routeIs('actuators*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cogs"></i>
                            <p>Actuators</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('automation.logs') }}" class="nav-link {{ request()->routeIs('automation.logs*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-clipboard-list"></i>
                            <p>Automation Logs</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('control.manual') }}" class="nav-link {{ request()->routeIs('control.manual*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-hand-paper"></i>
                            <p>Manual Control</p>
                          </a>
                        </li>
                        <li class="nav-item">
                          <a href="{{ route('control.manual-overrides') }}" class="nav-link {{ request()->routeIs('control.manual-overrides*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Manual Overrides</p>
                          </a>
                        </li>

                        <li class="nav-header">Monitoring & Alerts</li>
                        <li class="nav-item">
                          <a href="{{ route('alerts') }}" class="nav-link {{ request()->routeIs('alerts*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-bell"></i>
                            <p>Alerts</p>
                          </a>
                        </li>

                        <li class="nav-header">User & System</li>
                                      <li class="nav-item">
                                        <a href="{{ route('users') }}" class="nav-link {{ request()->routeIs('users*') ? 'active' : '' }}">
                                          <i class=" nav-icon fa fa-users"></i>
                                          <p>Users</p>
                                        </a>
                                      </li>
                                      <li class="nav-item">
                                        <a href="{{ route('help') }}" class="nav-link {{ request()->routeIs('help') ? 'active' : '' }}">
                                          <i class="nav-icon fas fa-question-circle"></i>
                                          <p>Help & Guide</p>
                                        </a>
                                      </li>                        <li class="nav-item ">
                          <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout').submit();"  class="nav-link">
                            <i class="nav-icon fas fa-door-open"></i>
                            <p class="text-danger" >
                              Logout
                              <form id="logout" action="{{route('logout') }}"  method="POST" >
                                  @csrf
                              </form>
                            </p>
                          </a>
                        </li>
                      </ul>
                    </nav>
                    <!-- /.sidebar-menu -->
                    {{-- @endif --}}

                    @if(Auth::user()->role == "staff")
                    <!-- Sidebar Menu -->
                    <nav class="mt-2">
                      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
                             with font-awesome or any other icon font library -->
                        <li class="nav-item">
                          <a href="{{ route('root') }}" class="nav-link">
                            <i class="nav-icon fa fa-globe "></i>

                            <p>
                              Home Page

                            </p>
                          </a>

                        </li>
                        <li class="nav-item">
                          <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                              Dashboard

                            </p>
                          </a>

                        </li>
                        {{-- <li class="nav-item">
                          <a href="{{ route('users') }}" class="nav-link">

                            <i class=" nav-icon fa fa-users" aria-hidden="true"></i>
                            <p>
                              Users

                            </p>
                          </a>
                        </li>
                        <li class="nav-header">Hero</li>
                        <li class="nav-item">
                          <a href="{{ route('hero') }}" class="nav-link">

                            <i class="fas fa-image "></i>
                            <p>
                              Hero Image
                            </p>
                          </a>
                        </li> --}}
                        <li class="nav-header">Blog</li>
                        <li class="nav-item">
                          <a href="{{ route('posts') }}" class="nav-link">

                            <i class=" nav-icon fa fa-coffee" aria-hidden="true"></i>
                            <p>
                              Posts

                            </p>
                          </a>
                        </li>
                        {{-- <li class="nav-item">
                          <a href="{{ route('categories') }}" class="nav-link">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>
                              Categories

                            </p>
                          </a>

                        </li> --}}
                        {{-- <li class="nav-item">
                          <a href="{{ route('tags') }}" class="nav-link">


                            <i class=" nav-icon fa fa-hashtag" aria-hidden="true"></i>
                            <p>
                              Tags

                            </p>
                          </a>

                        </li> --}}

                        {{-- <li class="nav-item">
                          <a href="{{ route('subscribers') }}" class="nav-link">

                            <i class=" nav-icon fa fa-at" aria-hidden="true"></i>
                            <p>
                              Subscribers

                            </p>
                          </a>

                        </li> --}}
                        {{-- <li class="nav-header">Home Page</li>
                        <li class="nav-item">
                          <a href="{{ route('section.partners') }}" class="nav-link">
                            <i class="fa fa-leaf nav-icon " aria-hidden="true"></i>
                            <p>Partners</p>
                          </a>
                        </li> --}}
                        <li class="nav-header">Training</li>
                        {{-- <li class="nav-item">
                          <a href="{{ route('cohort') }}" class="nav-link">

                           <i class="fa fa-calendar nav-icon "></i>
                            <p>Cohort</p>
                          </a>
                        </li> --}}

                        <li class="nav-item">
                          <a href="{{ route('cohort.candidates') }}" class="nav-link">
                            <i class="fa fa-users nav-icon" aria-hidden="true"></i>
                            <p>Cadidates</p>
                          </a>
                        </li>




                                      <li class="nav-header">Support</li>




                                      <li class="nav-item">




                                        <a href="{{ route('help') }}" class="nav-link {{ request()->routeIs('help') ? 'active' : '' }}">




                                          <i class="nav-icon fas fa-question-circle"></i>




                                          <p>Help & Guide</p>




                                        </a>




                                      </li>









                                                    <li class="nav-header">Support</li>









                                                    <li class="nav-item">









                                                      <a href="{{ route('help') }}" class="nav-link {{ request()->routeIs('help') ? 'active' : '' }}">









                                                        <i class="nav-icon fas fa-question-circle"></i>









                                                        <p>Help & Guide</p>









                                                      </a>









                                                    </li>



















                                                    <li class="nav-item ">









                                                      <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout').submit();"  class="nav-link">









                                                        <i class="nav-icon fas fa-door-open"></i>









                                                        <p class="text-danger" >









                                                          Logout









                                                          <form id="logout" action="{{route('logout') }}"  method="POST" >









                                                              @csrf









                                                          </form>









                                                        </p>









                                                      </a>









                                                    </li>

                      </ul>
                    </nav>
                    <!-- /.sidebar-menu -->
                    @endif

                    @if(Auth::user()->role == "normal")

                    <nav class="mt-2">
                      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
                             with font-awesome or any other icon font library -->
                        <li class="nav-item">
                          <a href="{{ route('root') }}" class="nav-link">
                            <i class="nav-icon fa fa-globe "></i>

                            <p>
                              Home Page

                            </p>
                          </a>

                        </li>
                        <li class="nav-item">
                          <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                              Dashboard

                            </p>
                          </a>

                        </li>

                        <li class="nav-item ">
                          <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout').submit();"  class="nav-link">

                            <i class="nav-icon fas fa-door-open"></i>
                            <p class="text-danger" >
                              Logout
                              <form id="logout" action="{{route('logout') }}"  method="POST" >
                                  @csrf
                              </form>
                            </p>
                          </a>


                        </li>

                      </ul>
                    </nav>

                    @endif


        </div>
        <!-- /.sidebar -->
      </aside>



</div>
