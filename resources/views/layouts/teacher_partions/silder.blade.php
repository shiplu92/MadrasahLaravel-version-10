 <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
     
      <span class="brand-text font-weight-light">Teacher Account successfully login</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
             </div>
        <div class="info">
          <a href="#" class="d-block">Account</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
    

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item menu-open">
            <a href="#" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('teacher.Profile')}}" class="nav-link">
                  <i class="fas fa-user "></i>
                  <p>Profile</p>
                </a>
              </li>
      
            </ul>
          </li>
          <li class="nav-item">
            <a href="{{route('teacher.passwordchange')}}" class="nav-link">
              <i class="fas fa-lock"></i>
              <p>
                Changes Password
                <span class="right badge badge-danger">New</span>
              </p>
            </a>
          </li>
      
          <li class="nav-header">Student part</li>
          <li class="nav-item">
            <a href="{{route('student.attandances')}}" class="nav-link">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>
              Student Attandances
                <span class="badge badge-info right">2</span>
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('studnt.stu')}}" class="nav-link">
              <i class="fas fa-pen"></i>
              <p>
                student mark Entry
              </p>
            </a>
          </li>
           <li class="nav-header">Teacher part</li>
          <li class="nav-item">
            <a href="{{route('salaryListte')}}" class="nav-link">
              <i class="nav-icon fas fa-columns"></i>
              <p>
               Salary List
              </p>
            </a>
          </li>

     
         
  <li class="nav-item">
            <a href="{{route('Time.table')}}" class="nav-link">
              <i class="nav-icon fas fa-clock"></i>
              <p>
              Time Table
              </p>
            </a>
          </li>
















        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>