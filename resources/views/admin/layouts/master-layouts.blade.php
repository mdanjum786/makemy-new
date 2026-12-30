<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin') | MakeMyCareers</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('assets')}}/plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('assets')}}/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('assets')}}/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="{{asset('assets')}}/plugins/sweetalert2/sweetalert2.min.css">
  <link rel="stylesheet" href="{{asset('assets')}}/plugins/summernote/summernote-bs4.min.css">
  <link rel="stylesheet" href="{{asset('assets')}}/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="{{asset('assets')}}/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <style>
    .error-msg{
      color:red;

      font-size:13px;

    }
  </style>
<style>
  /* Phones: wide tables scroll inside their own box, so the page itself stays in place */
  @media (max-width: 991px) {
    .content-wrapper .card-body, .content-wrapper .dataTables_wrapper, .content-wrapper .table-wrap { overflow-x: auto; }
    .content-wrapper .dt-buttons, .content-wrapper .btn-toolbar { flex-wrap: wrap; }
    .content-wrapper { overflow-x: clip; }
  }
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<!-- Site wrapper -->
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
     
    </ul>

      </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{url('/')}}" class="brand-link">
      <img src="{{ asset('assets/front/brand/round-icon.svg') }}" alt="" class="brand-image">
      <span class="brand-text">MakeMyCareers</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{asset('assets')}}/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Admin</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
     

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          
          <!-- Dashboard -->
          <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          
          <li class="nav-item {{ request()->routeIs('admin.category.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.category.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tags"></i>
              <p>
                Category
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.category.list')}}" class="nav-link {{ request()->routeIs('admin.category.list') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Category List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.category.add')}}" class="nav-link {{ request()->routeIs('admin.category.add') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Category</p>
                </a>
              </li>
             
            </ul>
          </li>
      

          <li class="nav-item {{ request()->routeIs('admin.slider.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.slider.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-images"></i>
              <p>
                Slider
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.slider.list')}}" class="nav-link {{ request()->routeIs('admin.slider.list') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Slider List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.slider.add')}}" class="nav-link {{ request()->routeIs('admin.slider.add') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Slider</p>
                </a>
              </li>
             
            </ul>
          </li>
      <!--     <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Region
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.region.list')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Region List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.region.add')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Region</p>
                </a>
              </li>
             
            </ul>
          </li> -->
        
         <!--  <li class="nav-item">
            <a href="#" class="nav-link">
            <i class="fa fa-building" aria-hidden="true"></i>
              <p>
                Developer
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.developer.list')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Developer List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.developer.add')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Developer</p>
                </a>
              </li>
             
            </ul>
          </li> -->

          <li class="nav-item {{ request()->routeIs('admin.client.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.client.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user-tie"></i>
              <p>
                Client
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.client.list')}}" class="nav-link {{ request()->routeIs('admin.client.list') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Client List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.client.add')}}" class="nav-link {{ request()->routeIs('admin.client.add') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Client</p>
                </a>
              </li>
             
            </ul>
          </li>

           <li class="nav-item {{ request()->routeIs('admin.course.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.course.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-graduation-cap"></i>
              <p>
                Course
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.course.list')}}" class="nav-link {{ request()->routeIs('admin.course.list') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Course List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.course.add')}}" class="nav-link {{ request()->routeIs('admin.course.add') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Course</p>
                </a>
              </li>
             
            </ul>
          </li>

          <li class="nav-item {{ request()->routeIs('admin.job-guarantee-course.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.job-guarantee-course.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-certificate"></i>
              <p>
                Job Guarantee Course
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.job-guarantee-course.index')}}" class="nav-link {{ request()->routeIs('admin.job-guarantee-course.index') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Course List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.job-guarantee-course.create')}}" class="nav-link {{ request()->routeIs('admin.job-guarantee-course.create') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Course</p>
                </a>
              </li>
             
            </ul>
          </li>
          

             <li class="nav-item {{ request()->routeIs('admin.internship-program.*') || request()->routeIs('admin.internship-enrollment.*') ? 'menu-open' : '' }}">
               <a href="#" class="nav-link {{ request()->routeIs('admin.internship-program.*') || request()->routeIs('admin.internship-enrollment.*') ? 'active' : '' }}">
                 <i class="nav-icon fas fa-briefcase"></i>
                 <p>
                   Internship
                   <i class="right fas fa-angle-left"></i>
                 </p>
               </a>
               <ul class="nav nav-treeview">
                 <li class="nav-item">
                   <a href="{{ route('admin.internship-program.index') }}" class="nav-link {{ request()->routeIs('admin.internship-program.index') ? 'active' : '' }}">
                     <i class="far fa-circle nav-icon"></i>
                     <p>Program List</p>
                   </a>
                 </li>
                 <li class="nav-item">
                   <a href="{{ route('admin.internship-program.create') }}" class="nav-link {{ request()->routeIs('admin.internship-program.create') ? 'active' : '' }}">
                     <i class="far fa-circle nav-icon"></i>
                     <p>Add Program</p>
                   </a>
                 </li>
                 <li class="nav-item">
                   <a href="{{ route('admin.internship-enrollment.index') }}" class="nav-link {{ request()->routeIs('admin.internship-enrollment.*') ? 'active' : '' }}">
                     <i class="far fa-circle nav-icon"></i>
                     <p>Enrollments</p>
                   </a>
                 </li>
                 <li class="nav-item">
                   <a href="{{ route('admin.certificate-company.index') }}" class="nav-link {{ request()->routeIs('admin.certificate-company.*') ? 'active' : '' }}">
                     <i class="far fa-circle nav-icon"></i>
                     <p>Certificate Companies</p>
                   </a>
                 </li>
               </ul>
             </li>
   
             <li class="nav-item {{ request()->routeIs('admin.blog.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-blog"></i>
              <p>
                Blog
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.blog.list')}}" class="nav-link {{ request()->routeIs('admin.blog.list') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Blog List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.blog.add')}}" class="nav-link {{ request()->routeIs('admin.blog.add') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Blog</p>
                </a>
              </li>
             
            </ul>
          </li>
        
          <li class="nav-item {{ request()->routeIs('admin.hr-document.*') || request()->routeIs('admin.hr-company.*') || request()->routeIs('admin.hr-payroll.*') || request()->routeIs('admin.hr-template.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.hr-document.*') || request()->routeIs('admin.hr-company.*') || request()->routeIs('admin.hr-payroll.*') || request()->routeIs('admin.hr-template.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-file-signature"></i>
              <p>
                HR Documents
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.hr-document.index') }}" class="nav-link {{ request()->routeIs('admin.hr-document.index') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>All Documents</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.hr-document.create', ['type' => 'offer_letter']) }}" class="nav-link {{ request()->routeIs('admin.hr-document.create') && request('type', 'offer_letter') === 'offer_letter' ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Offer Letter</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.hr-document.create', ['type' => 'experience_letter']) }}" class="nav-link {{ request()->routeIs('admin.hr-document.create') && request('type') === 'experience_letter' ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Experience / Relieving</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.hr-document.create', ['type' => 'salary_structure']) }}" class="nav-link {{ request()->routeIs('admin.hr-document.create') && request('type') === 'salary_structure' ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Salary Structure</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.hr-document.create', ['type' => 'salary_slip']) }}" class="nav-link {{ request()->routeIs('admin.hr-document.create') && request('type') === 'salary_slip' ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Salary Slip</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.hr-company.index') }}" class="nav-link {{ request()->routeIs('admin.hr-company.*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>HR Companies</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.hr-payroll.settings') }}" class="nav-link {{ request()->routeIs('admin.hr-payroll.*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Payroll Settings</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.hr-template.index') }}" class="nav-link {{ request()->routeIs('admin.hr-template.*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Document Templates</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item  {{ request()->routeIs('admin.user.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-users"></i>
              <p>
                User Management
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.user.list')}}" class="nav-link {{ request()->routeIs('admin.user.list') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>User List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.user.add')}}" class="nav-link {{ request()->routeIs('admin.user.add') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add User</p>
                </a>
              </li>
             
            </ul>
          </li>

          <li class="nav-item {{ request()->routeIs('admin.partners.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-handshake"></i>
              <p>
                Partners
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.partners.index')}}" class="nav-link {{ request()->routeIs('admin.partners.index') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Partners List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.partners.create')}}" class="nav-link {{ request()->routeIs('admin.partners.create') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Partner</p>
                </a>
              </li>
             
            </ul>
          </li>

          <li class="nav-item {{ request()->routeIs('admin.testimonials.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-quote-left"></i>
              <p>
                Testimonials
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.testimonials.index')}}" class="nav-link {{ request()->routeIs('admin.testimonials.index') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Testimonials List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.testimonials.create')}}" class="nav-link {{ request()->routeIs('admin.testimonials.create') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Testimonial</p>
                </a>
              </li>
             
            </ul>
          </li>

          <li class="nav-item {{ request()->routeIs('admin.enquiry.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.enquiry.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-envelope"></i>
              <p>
                Enquiries
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.enquiry.list')}}" class="nav-link {{ request()->routeIs('admin.enquiry.list') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Enquiry List</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item {{ request()->routeIs('admin.address.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.address.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-map-marker-alt"></i>
              <p>
                Addresses
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.address.index') }}" class="nav-link {{ request()->routeIs('admin.address.index') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Address List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.address.create') }}" class="nav-link {{ request()->routeIs('admin.address.create') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Address</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item {{ request()->routeIs('admin.announcement.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.announcement.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-bullhorn"></i>
              <p>
                Announcements
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.announcement.index') }}" class="nav-link {{ request()->routeIs('admin.announcement.index') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Announcement List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.announcement.create') }}" class="nav-link {{ request()->routeIs('admin.announcement.create') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Add Announcement</p>
                </a>
              </li>
            </ul>
          </li>
           <li class="nav-item">
            <a href="{{route('admin.pdf.index')}}" class="nav-link {{ request()->routeIs('admin.pdf.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-file-pdf"></i>
              <p>PDF Editor</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('admin.page-settings.index') }}" class="nav-link {{ request()->routeIs('admin.page-settings.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-image"></i>
              <p>Page Banners</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{route('admin.config')}}" class="nav-link {{ request()->routeIs('admin.config') ? 'active' : '' }}">
              <i class="nav-icon fas fa-cog"></i>
              <p>Config</p>
            </a>
          </li>
            <li class="nav-item">
            <a href="{{route('admin.privacy-policy')}}" class="nav-link {{ request()->routeIs('admin.privacy-policy') ? 'active' : '' }}">
              <i class="nav-icon fas fa-shield-alt"></i>
              <p>Privacy Policy</p>
            </a>
          </li>
            <li class="nav-item">
            <a href="{{route('admin.term')}}" class="nav-link {{ request()->routeIs('admin.term') ? 'active' : '' }}">
              <i class="nav-icon fas fa-file-contract"></i>
              <p>Term & Conditions</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{route('admin.logout')}}" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="javascript:void(0);" class="nav-link btn-update-password">
              <i class="nav-icon fas fa-key"></i>
              <p>Update Password</p>
            </a>
          </li>
      
       
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
 

    <!-- Main content -->
    <section class="content mt-10 " style="margin-top: 30px">

      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <!-- Default box -->
            <div class="card mb-3 mt-3">
             <!--  <div class="card-header">
                <h3 class="card-title"></h3>

               
              </div> -->
              <div class="card-body">
                @yield('content', '')
              </div>
              <!-- /.card-body -->
             <!--  <div class="card-footer">
                Footer
              </div> -->
              <!-- /.card-footer-->
            </div>
            <!-- /.card -->
          </div>
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer mt-3">
    <div class="float-right d-none d-sm-block">
      <b>Version</b> 3.2.0
    </div>
    <strong>Copyright &copy; {{date('Y')}} <a href="javascript:void(0)"></a>.</strong> All rights reserved.
  </footer>

 
  <!-- /.control-sidebar -->

  {{--Modal  --}}
  <!-- The Modal -->
<div class="modal" id="update-password-modal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Change Password</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
          <form action="" class="update-password-form" id="update-password-form">
              <div class="row mb-3">
                <div class="col-12 error-parent">
                  <input type="password" class="form-control" name="password" placeholder="Password" />
                  <div class="error-msg"></div>
                </div>
              </div>
              <div class="row mb-3">
                <div class="col-12 error-parent">
                  <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" />
                  <div class="error-msg"></div>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-12">
                  <input type="submit" class="btn btn-primary" name="submit" value="Submit" />
                </div>
              </div>
          </form>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="{{asset('assets')}}/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('assets')}}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="{{asset('assets')}}/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="{{asset('assets')}}/dist/js/adminlte.min.js"></script>
<script src="{{asset('assets')}}/plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="{{asset('assets')}}/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{asset('assets')}}/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="{{asset('assets')}}/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="{{asset('assets')}}/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="{{asset('assets')}}/plugins/jszip/jszip.min.js"></script>
<script src="{{asset('assets')}}/plugins/pdfmake/pdfmake.min.js"></script>
<script src="{{asset('assets')}}/plugins/pdfmake/vfs_fonts.js"></script>
<script src="{{asset('assets')}}/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="{{asset('assets')}}/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="{{asset('assets')}}/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="{{asset('assets')}}/plugins/summernote/summernote-bs4.min.js"></script>
<script src="{{asset('assets')}}/plugins/select2/js/select2.min.js"></script>
<script>
  $(function(){
    //$('#update-password-modal').modal('show');
    $(document).on('submit', '#update-password-form', function(e){
      e.preventDefault();
      //alert('testttt')
      let _this = $(this);
        $.ajax({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
          url: '{{route("admin.password.update")}}',
          type: 'POST',
          data: _this.serialize(),
          beforeSend:function(){
            _this.find('[type="submit"]').prop('disabled', true);
            _this.find('[type="submit"]').val('Please Wait...');
          },
          success: function(res) {
           //Swal.fire(res.msg);
   					if(res.status){
   						Swal.fire({
						  icon: "success",
						  title: "Success",
						  text: res.msg,
						 // footer: '<a href="#">Why do I have this issue?</a>'
						});
            $('.error-msg').html('');
   						$('#update-password-form')[0].reset();
						 //$('#preview').html('Image Preview')
   					}else{
   						Swal.fire({
						  icon: "error",
						  title: "Oops...",
						  text: res.msg,
						 // footer: '<a href="#">Why do I have this issue?</a>'
						});
   						if(res.errors){
   							$.each(res.errors, function(name, error){
								console.log(name, error);
								_this.find(`[name="${name}"]`)
								.closest('.error-parent')
								.find('.error-msg').html(error[0]);
							});
   						}
   					}
          },
          complete:function(){
            _this.find('[type="submit"]').prop('disabled', false);
            _this.find('[type="submit"]').val('Submit');
          }
      });
    });

    $(document).on('click', '.btn-update-password', function(){
      $('#update-password-modal').modal('show');
    });
    $(document).on('input', '#update-password-form [name]',function(){
      let _this = $(this);
      _this.closest('.error-parent').find('.error-msg').html('');
    });
  });
</script>
<!-- AdminLTE for demo purposes -->
@stack('scripts')
@stack('custom-scripts')

<script>
  document.querySelectorAll('.content-wrapper table').forEach(function (table) {
    if (table.closest('.card-body, .dataTables_wrapper, .table-responsive, .note-editor, .table-wrap')) return;
    var box = document.createElement('div');
    box.className = 'table-wrap';
    table.parentNode.insertBefore(box, table);
    box.appendChild(table);
  });
</script>
</body>
</html>
