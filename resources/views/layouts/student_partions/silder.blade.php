<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
  

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="public/shiplu/dist/img/avatar5.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Student Account</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
     

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item menu-open">
      
            <ul class="nav nav-treeview">
            
              <li class="nav-item">
                <a href="{{route('stud')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dashboard </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('stud')}}" class="nav-link">
                  <i class="fas fa-users nav-icon"></i>
                  <p>Profile</p>
                </a>
              </li>
            </ul>
          </li>




    <li class="nav-item">
            <a href="{{route('stud.password')}}" class="nav-link">
              <i class="nav-icon fas fa-lock"></i>
              <p class="text-success">
                Password Changes
                <span class="right badge badge-danger">New</span>
              </p>
            </a>
          </li>




















          <li class="nav-item">
            <a href="{{route('stud.result')}}" class="nav-link">
              <i class="nav-icon fas fa-file"></i>
              <p>
                Result
                <span class="right badge badge-danger">New</span>
              </p>
            </a>
          </li>


         









          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Student Free List
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">2</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('view.monthly')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Month Free List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('view.exam')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Exam Free List</p>
                </a>
              </li>





            </ul>
          </li>




        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>