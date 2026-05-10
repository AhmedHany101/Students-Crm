@extends('layouts.layout')
@section('layout')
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
@if(session('errorMesg'))
<div id="errorMessage" class="alert_danger alerterr"><span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>{{ session('errorMesg') }}</div>
<script>
    // Show the error message
    document.getElementById('errorMessage').style.display = 'block';
    // Hide the error message after 5 seconds
    setTimeout(function() {
        document.getElementById('errorMessage').style.display = 'none';
    }, 5000);
</script>
@elseif(session('success'))
<div id="successMessage" class="alert_danger alert"><span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>{{ session('success') }}</div>
<script>
    // Show the error message
    document.getElementById('successMessage').style.display = 'block';
    // Hide the error message after 5 seconds
    setTimeout(function() {
        document.getElementById('successMessage').style.display = 'none';
    }, 5000);
</script>
@endif
<main id="main" class="main">
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <h5 class="card-title" style="text-align: right;">بينات الخدمات</h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#basicModal">
                            اضافة مستخدم جديدة
                        </button>
                        <!-- Table with stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">حذف</th>
                                    <th scope="col">تعديل</th>
                                    <th scope="col">الدور</th>
                                    <th scope="col">اسم المستخدم</th>
                                    <th scope="col">الاسم</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                @php $encryptedId = Crypt::encryptString($user->id); @endphp
                                <tr>
                                    <td>
                                        <a href="/admin/delete/user/{{$encryptedId}}" type="button" class="btn btn-danger" onclick="return confirmDelete();"> حذف </a>
                                    </td>
                                    <script>
                                        function confirmDelete() {
                                            return confirm('هل أنت متأكد أنك تريد حذف هذه المستخدم ؟');
                                        }
                                    </script>
                                    <td>
                                        <button type="button" class="btn btn-success editeUser" id="editeUser"
                                            data-toggle="modal" data-target="#editeUserModel"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-username="{{ $user->username }}">
                                            تعديل
                                        </button>
                                    </td> <!-- Closing td tag added here -->
                                    <td>
                                        @if($user->role_as == $admin)
                                        ادمن
                                        @elseif($user->role_as == $staff)
                                        موظف
                                        @endif
                                    </td>
                                    <td>{{$user->username}}</td>
                                    <td>{{$user->name}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- End Table with stripped rows -->
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<div class="modal fade" id="basicModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="align-items: right;"> عملية سحب </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{url('/create/user')}}" method="post">
                @csrf
                <div class="modal-body" style="direction: rtl;">
                    <div class="col-md-12">
                        <label for="inputName5" class="form-label">الاسم</label>
                        <input name="name" type="text" class="form-control" id="inputName5" required>
                    </div>
                    <div class="col-md-12">
                        <label for="inputName5" class="form-label">اسم المستخدم</label>
                        <input name="username" type="text" class="form-control" id="inputName5" required>
                    </div>
                    <div class="col-md-12">
                        <label for="inputName5" class="form-label">الرقم السري</label>
                        <input name="password" type="text" class="form-control" id="inputName5" required>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="userType" value="admin" id="flexRadioDefault1">
                        <label class="form-check-label" for="flexRadioDefault1">
                            ادمن
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="userType" value="staff" id="flexRadioDefault2" checked>
                        <label class="form-check-label" for="flexRadioDefault2">
                            موظف
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">الغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="editeUserModel" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="align-items: right;">اضافة خدمة جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('/admin/edite/user') }}" method="post">
                @csrf
                <div class="modal-body" style="direction: rtl;">
                    <div class="col-md-12">
                        <input type="hidden" name="id" id="id">
                        <label for="inputName5" class="form-label">اسم</label>
                        <input name="name" type="text" class="form-control" id="name" required>
                    </div>
                    <div class="col-md-12">
                        <label for="inputName5" class="form-label">اسم المستخدم</label>
                        <input name="username" type="text" class="form-control" id="username" required>
                    </div>
                    <div class="col-md-12">
                        <label for="inputName5" class="form-label">ادخال رقم سري جديد</label>
                        <input name="password" type="text" class="form-control" id="password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">الغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        $('.editeUser').on('click', function() {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let username = $(this).data('username');

            $('#id').val(id);
            $('#name').val(name);
            $('#username').val(username);
            $('#editeUserModel').modal('show'); // Fixed ID here
        });
    });
</script>
@endsection