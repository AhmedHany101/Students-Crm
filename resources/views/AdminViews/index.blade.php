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
<style>
       .alerterr {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 20px;
            background-color: red;
            /* Red */
            color: white;
            margin-bottom: 15px;
            z-index: 9999999;
        }

        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 20px;
            background-color: green;
            /* Red */
            color: white;
            margin-bottom: 15px;
            z-index: 9999999;
        }

        /* The close button */
        .closebtn {
            margin-left: 15px;
            color: white;
            font-weight: bold;
            float: right;
            font-size: 22px;
            line-height: 20px;
            cursor: pointer;
            transition: 0.3s;
        }
</style>
    <main>
    @if(session('errorMesg'))
    <div id="errorMessage" class="alert_danger alerterr"><span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>{{ session('errorMesg') }}</div>
    <script>
        // Show the error message
        document.getElementById('errorMessage').style.display = 'block';
        // Hide the error message after 5 seconds
        setTimeout(function() {
            document.getElementById('errorMessage').style.display = 'none';
        }, 5000);
        console.log('err');
    </script>
    @endif
        <div class="container">

            <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                            <div class="d-flex justify-content-center py-4">
                                <a href="url('/')" class="logo d-flex align-items-center w-auto">
                                    <img src="{{asset('AdminFront')}}/assets/img/logo.png" alt="">
                                    <span class="d-none d-lg-block">Student Manager</span>
                                </a>
                            </div><!-- End Logo -->

                            <div class="card mb-3">

                                <div class="card-body">
                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">تسجيل الدخول إلى حسابك</h5>
                                        <p class="text-center small">أدخل اسم المستخدم وكلمة المرور لتسجيل الدخول</p>
                                    </div>

                                    <form action="{{url('/login')}}" method="post" class="row g-3 needs-validation" novalidate>
                                        @csrf
                                        <div class="col-12">
                                            <label for="yourUsername" class="form-label" style="display: block; text-align: right;">اسم المستخدم</label>
                                            <div class="input-group has-validation">
                                                <input type="text" name="username" class="form-control" id="yourUsername" required>
                                                <div class="invalid-feedback">الرجاء إدخال اسم المستخدم الخاص بك.</div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label for="yourUsername" class="form-label" style="display: block; text-align: right;"> كلمة المرور</label>
                                            <div class="input-group has-validation">
                                                <input type="password" name="password" class="form-control" id="yourPassword" required>
                                                <div class="invalid-feedback">الرجاء إدخال كلمة المرور الخاصة بك!</div>
                                            </div>
                                            <div class="col-12 mt-3">
                                                <button class="btn btn-primary w-100" type="submit">تسجيل الدخول</button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            </div>

                            <div class="credits">
                                <!-- All the links in the footer should remain intact. -->
                                <!-- You can delete the links only if you purchased the pro version. -->
                                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                                <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
                                Designed by <a href="https://www.icanforsoftware.com/">ICANFORSOFTWARE</a>
                            </div>

                        </div>
                    </div>
                </div>

            </section>

        </div>
    </main><!-- End #main -->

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