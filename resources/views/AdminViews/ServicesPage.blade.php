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
                            اضافة خدمة جديدة
                        </button>
                        <div class="modal fade" id="basicModal" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" style="align-items: right;">اضافة خدمة جديدة</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{url('/admin/add/service')}}" method="post">
                                        @csrf
                                        <div class="modal-body" style="direction: rtl;">
                                            <div class="col-md-12">
                                                <label for="inputName5" class="form-label">الخدمة</label>
                                                <input name="name" type="text" class="form-control" id="inputName5" required>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="inputName5" class="form-label">وصف الخدمة</label>
                                                <textarea name="description" id="" class="form-control"></textarea>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="inputName5" class="form-label">السعر</label>
                                                <input name="cost" type="number" class="form-control" id="inputName5">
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
                        <!-- Table with stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>

                                    <th scope="col">حذف</th>
                                    <th scope="col">تعديل</th>
                                    <th scope="col">الوصف</th>
                                    <th scope="col">السعر</th>
                                    <th scope="col">الخدمة</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
                                @php $encryptedId = Crypt::encryptString($service->id);
                                @endphp
                                <tr>

                                    <td>
                                        <a href="/admin/delete/service/{{$encryptedId}}" type="button" class="btn btn-danger" onclick="return confirmDelete();"> حذف </a>
                                    </td>

                                    <script>
                                        function confirmDelete() {
                                            return confirm('هل أنت متأكد أنك تريد حذف هذه الخدمة؟');
                                        }
                                    </script>
                                    <td>
                                        <button type="button" class="btn btn-success editeService" id="editeService" data-toggle="modal" data-target="#editeServiceModel"
                                            data-Id="{{ $service->id }}"
                                            data-name="{{ $service->name }}"
                                            data-description="{{ $service->description }}"
                                            data-cost="{{ $service->cost }}">
                                            تعديل
                                        </button>
                                    </td>
                                    <td>{{$service->description}}</td>

                                    <td>{{$service->cost}}</td>

                                    <td>{{$service->name}}</td>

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
<div class="modal fade" id="editeServiceModel" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="align-items: right;">اضافة خدمة جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{url('/admin/edite/service')}}" method="post">
                @csrf
                <div class="modal-body" style="direction: rtl;">
                    <div class="col-md-12">
                        <input type="hidden" name="id" id="id">
                        <label for="inputName5" class="form-label">الخدمة</label>
                        <input name="name" type="text" class="form-control" id="name" required>
                    </div>
                    <div class="col-md-12">
                        <label for="inputName5" class="form-label">وصف الخدمة</label>
                        <textarea name="description" id="description" class="form-control"></textarea>
                    </div>
                    <div class="col-md-12">
                        <label for="inputName5" class="form-label">السعر</label>
                        <input name="cost" type="number" class="form-control" id="description">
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        $('.editeService').on('click', function() {
            let id = $(this).data('id');
            let name = $(this).data('name')
            let description = $(this).data('description')
            let cost = $(this).data('cost')

            $('#id').val(id);
            $('#name').val(name);
            $('#description').val(description);
            $('#cost').val(cost);
            $('#editeServiceModel').modal('show');
        });


    });
</script>
@endsection