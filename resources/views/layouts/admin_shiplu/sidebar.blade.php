  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
     
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      
        <div class="info">
          <a href="{{route('admin.home')}}" class="d-block">{{Auth::user()->name}}</a>
        </div>
      </div>

 

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
   


   <li class="nav-item">
            <a href="{{route('admin.home')}}" class="nav-link active">
              <i class="right fas "></i>
              <p>
             Dashboard
                <span class="badge badge-info right"></span>
              </p>
            </a>
          </li>

 









      
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-copy"></i>
              <p>
             Academics
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right"></span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('yeartpi.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Session/Year</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('class.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Class</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('Shift.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Shift</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('group.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Group</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('subjectController.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>subject </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('AssingSubjectController.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                   <p>Assings <small>subject</small></p>
                </a>
              </li>


 <li class="nav-item">
                <a href="{{route('TclassRoomController')}}" class="nav-link">
                  <i class="fas fa-home nav-icon"></i>
                   <p>Class <small>Room</small></p>
                </a>
              </li>

















         <li class="nav-item">
                <a href="{{route('paymentgetwayBDController.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>BD-Payment</p>
                </a>
              </li>

    

            </ul>
          </li>

 @if(Auth::user()->student_admission==1)
    <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-chart-pie"></i>
              <p>
                Student Admission
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('details.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p> Admission Free Details</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('Admissions.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p> Admission  Details</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('offline.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Offline Admission </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{route('RollGeanarag.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>student Roll Granarate</p>
                </a>
              </li>

                <li class="nav-item">
                <a href="{{route('RollGeanarag.promot')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>student Promoto</p>
                </a>
              </li>


            </ul>
          </li>


@endif




 @if(Auth::user()->student_monthly==1)



              <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-chart-pie"></i>
              <p>
              Student Monthly Free
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('AssignsFeeController.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Assings monthly FREE</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('collectionindex.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Student Monthly Free Collection</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('list')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Student Monthly Free List</p>
                </a>
              </li>
              
        




            </ul>
          </li>
@endif
 @if(Auth::user()->student_exam==1)

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-chart-pie"></i>
              <p>
               Student Exam Free
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('Studindex')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Exam Type</p>
                </a>
              </li>










              
              <li class="nav-item">
                <a href="{{route('examStudindex')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Exam Assings Free</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('frCollection')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Free Collection</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('checkExamFree')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Free check</p>
                </a>
              </li>
            </ul>
          </li>

@endif










          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tree"></i>
              <p>
               Student Mark 
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>

            <ul class="nav nav-treeview">
              @if(Auth::user()->role_id==1)
              <li class="nav-item">
                <a href="{{route('getpointConer.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>GetPoint</p>
                </a>
              </li>
              @endif
                 @if(Auth::user()->student_mark==1)
              <li class="nav-item">
                <a href="{{route('markController.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Student Mark </p>
                </a>
              </li>
              @endif
              @if(Auth::user()->teacher==1)
              <li class="nav-item">
                <a href="{{route('markController.update')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Student Mark Update</p>
                </a>
              </li>
              @endif
              <li class="nav-item">
                <a href="{{route('marksheetController.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>student Marksheet</p>
                </a>
              </li>

        <!--       <li class="nav-item">
                <a href="pages/UI/modals.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Modals & Alerts</p>
                </a>
              </li>
 -->
         
         
         





            </ul>
          </li>

@if(Auth::user()->student_allresult==1)
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
              ALL Result Student
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('ResultAllController.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>ALL Result</p>
                </a>
              </li>

         
           



            </ul>
          </li>
@endif








@if(Auth::user()->studentList==1)

    <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
              ALL  Student List
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('AlllistStudent')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>ALL Student List</p>
                </a>
              </li>

         
           



            </ul>
          </li>



@endif






















@if(Auth::user()->student_idcard==1)
     <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Student ID Card
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>

            <ul class="nav nav-treeview">

              <li class="nav-item">
                <a href="{{route('StudentIdCardController.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>ID-Card</p>
                </a>
              </li>

          
           
            </ul>

          </li>

@endif





@if(Auth::user()->userrole==1)

<li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-table"></i>
              <p>
                Student Admit Card Ganarate
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>

            <ul class="nav nav-treeview">

              <li class="nav-item">
                <a href="{{route('admitcard')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Admit card Active</p>
                </a>
              </li>

          
           
            </ul>





     <ul class="nav nav-treeview">

              <li class="nav-item">
                <a href="{{route('admit.dowln')}}" class="nav-link">
                  <i class="fas fa-download"></i>
                  <p>Admit card Download</p>
                </a>
              </li>

          
           
            </ul>

 <ul class="nav nav-treeview">

              <li class="nav-item">
                <a href="{{route('d.imhh')}}" class="nav-link">
                  <i class="fas fa-trash"></i>
                  <p>Admit card Delete</p>
                </a>
              </li>

          
           
            </ul>











          </li>




@endif





























          <li class="nav-item">
        

            <ul class="nav nav-treeview">

            </ul>

          </li>


@if(Auth::user()->operatior==1)

          <li class="nav-header">Employee</li>
          <li class="nav-item">
            <a href="{{route('DesignutreController.index')}}" class="nav-link">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>
              Designature
                <span class="badge badge-info right">2</span>
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('EmployeeController.index')}}" class="nav-link">
              <i class="nav-icon far fa-image"></i>
              <p>
                Employee Registations 
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{route('EmployeeLeaveController.index')}}" class="nav-link">
              <i class="nav-icon fas fa-columns"></i>
              <p>
                Employee Leave
              </p>
            </a>
          </li>
              <li class="nav-item">
            <a href="{{route('AttandancesControployee.index')}}" class="nav-link">
              <i class="nav-icon fas fa-columns"></i>
              <p>
               Employee Attandances
              </p>
            </a>
          </li>
              <li class="nav-item">
            <a href="{{route('EmployeeSalaryController.index')}}" class="nav-link">
              <i class="nav-icon fas fa-columns"></i>
              <p>
                Employee Salary
              </p>
            </a>
          </li>

@endif


@if(Auth::user()->status==1)


    <li class="nav-item">
            <a href="{{route('TimeTaContro.inde')}}" class="nav-link">
              <i class="nav-icon fas fa-clock"></i>
              <p>
              Time Table
              </p>
            </a>
          </li>
@endif





















@if(Auth::user()->othercost==1)

          <li class="nav-header">Account</li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon far fa-envelope"></i>
              <p>
              Other Cost
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('otherCostController.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Other Cost</p>
                </a>
              </li>

          <!--     <li class="nav-item">
                <a href="pages/mailbox/compose.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Employee Salary</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="pages/mailbox/read-mail.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Read</p>
                </a>
              </li> -->



              
            </ul>
          </li>

@endif








@if(Auth::user()->report==1)
          <li class="nav-header">Report</li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Report
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('ReportEmployeeController.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Employee Attandance Report</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('List.Controller')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Student Attandances Report</p>
                </a>
              </li>
        
            </ul>
            @endif
          </li>




@if(Auth::user()->website==1)


          <li class="nav-header">Setting</li>



          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon far fa-plus-square"></i>
              <p>
                Setting
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>

            <ul class="nav nav-treeview">
            



              <li class="nav-item">
                <a href="{{route('notices.Controllers')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Notices</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('Insti.tuteControllers')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Institute Photo &Gallary</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('video.lers')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Video</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('FrontentCon.trollers')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Principal</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('head.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>HeadTeacher</p>
                </a>
              </li>
        
            </ul>

            @endif
          </li>
         
            </ul>
          </li>
    
@if(Auth::user()->role_id==1)
             <li class="nav-header">Role Access Control</li>
          <li class="nav-item">
            <a href="{{route('userrole')}}" class="nav-link">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>
              Admin User Roles Control
                <span class="badge badge-info right">2</span>
              </p>
            </a>
          </li>
          @endif
        
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>