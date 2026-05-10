<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Student Manager</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{asset('AdminFront')}}/assets/img/favicon.png" rel="icon">
  <link href="{{asset('AdminFront')}}/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{asset('AdminFront')}}/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{asset('AdminFront')}}/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="{{asset('AdminFront')}}/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="{{asset('AdminFront')}}/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="{{asset('AdminFront')}}/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="{{asset('AdminFront')}}/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="{{asset('AdminFront')}}/assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{asset('AdminFront')}}/assets/css/style.css" rel="stylesheet">
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center" style="direction: rtl;">

    <div class="d-flex align-items-center justify-content-between">
      <a href="{{url('/admin/dashboard')}}" class="logo d-flex align-items-center">
        <img src="{{asset('AdminFront')}}/assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">Student Manager </span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->


  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar" style="direction: rtl;">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="{{url('/admin/dashboard')}}">
          <i class="bi bi-grid"></i>
          <span>الرئيسية</span>
        </a>
      </li><!-- End Dashboard Nav -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{url('/admin/services')}}">
          <i class="bi bi-boxes"></i>
          <span>الخدمات</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{url('/admin/student/add')}}">
          <i class="bi bi-file-plus"></i>
          <span>اضافة طالب</span>
        </a>
      </li>
      @if(auth()->user()->role_as == $admin)

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{url('/admin/mony/reports')}}">
          <i class="bi bi-safe2-fill"></i>
          <span> الخزنة</span>
        </a>
      </li>
      @endif
      @if(auth()->user()->role_as == $admin)
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{url('/admin/users')}}">
          <i class="bi bi-person-fill-gear"></i>
          <span> المستخدمين</span>
        </a>
      </li>
      @endif
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{url('/admin/students')}}">
          <i class="bi bi-people-fill"></i>
          <span> الطلاب</span>
        </a>
      </li>
      @if(auth()->user()->role_as == $admin)

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{url('/admin/trash')}}">
        <i class="bi bi-trash"></i>
          <span> المهملات</span>
        </a>
      </li>
      @endif
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{url('/admin/logout')}}">
          <i class="bi bi-box-arrow-left"></i>
          <span> تسجبل خروج</span>
        </a>
      </li>

    </ul>

  </aside><!-- End Sidebar-->
  @yield("layout")


  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>ICANFORSOFTWARE</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
      Designed by <a href="https://www.icanforsoftware.com/">ICANFORSOFTWARE</a>
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{asset('AdminFront')}}/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="{{asset('AdminFront')}}/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset('AdminFront')}}/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="{{asset('AdminFront')}}/assets/vendor/echarts/echarts.min.js"></script>
  <script src="{{asset('AdminFront')}}/assets/vendor/quill/quill.min.js"></script>
  <script src="{{asset('AdminFront')}}/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="{{asset('AdminFront')}}/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="{{asset('AdminFront')}}/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="{{asset('AdminFront')}}/assets/js/main.js"></script>

</body>

</html>