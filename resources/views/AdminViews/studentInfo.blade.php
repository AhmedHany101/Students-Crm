@extends('layouts.layout')
@section('layout')
<style>
    form {
        direction: rtl;
    }

    .card-title {
        text-align: right;
    }
</style>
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
<style>
    .disabled {
        pointer-events: none;
        opacity: 0.5;
        cursor: not-allowed;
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
                    @if(auth()->user()->role_as == $admin)
                    <div class="col-md-12 m-2">
                        <button class="btn btn-primary" type="button" id="editButton">تعديل</button>
                    </div>
                    <div id="successMessage" class="alert alert-success" style="display: none;">
                        <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                        يمكنك التعديل
                    </div>
                    <script>
                        document.getElementById('editButton').addEventListener('click', function() {
                            var inputFields = document.querySelectorAll('.form-control');
                            var save =document.querySelectorAll('.save');
                            inputFields.forEach(function(input) {
                                // input.readOnly = !input.readOnly;
                                input.disabled = !input.disabled;

                            });
                            save.forEach(function(input) {
                                // input.readOnly = !input.readOnly;
                                input.disabled = !input.disabled;

                            });
                            // Enable the "not available" checkbox
                            document.getElementById('gridCheck').disabled = false;

                            this.style.display = 'none';
                            document.getElementById('successMessage').style.display = 'block';
                            var deleteLinks = document.querySelectorAll('.delete-link');
                            deleteLinks.forEach(function(link) {
                                link.style.display = 'block';
                            });



                            setTimeout(function() {
                                document.getElementById('successMessage').style.display = 'none';
                            }, 5000);
                        });
                    </script>
                    @endif
                    <div class="card-body">
                        @php $encryptedId = Crypt::encryptString($student->id);
                        @endphp

                        <h5 class="card-title">اضف بينات الطالب</h5>
                        <form class="row g-3" action="{{url('/admin/edite/student/data')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{$student->id}}">
                            <div class="col-md-3">
                                <label for="inputName5" class="form-label">اسم الطالب</label>
                                <input name="studentName" type="text" class="form-control" id="inputName5" value="{{$student->studentName}}" disabled>
                            </div>
                            <div class="col-md-3">
                                <label for="inputName5" class="form-label">البريد الالكتروني</label>
                                <input name="email" type="text" value="{{$student->email}}" class="form-control" id="inputName5" disabled>
                            </div>
                            <div class="col-md-3">
                                <label for="inputName5" class="form-label">رقم التيليفون</label>
                                <input name="phone" type="text" value="{{$student->phone}}" class="form-control" id="inputName5" disabled>
                            </div>
                            <div class="col-md-3">
                                <label for="inputName5" class="form-label">رقم جواز السفر</label>
                                <input name="passport_number" value="{{$student->passport_number}}" type="text" class="form-control" id="inputName5" disabled>
                            </div>
                            <div class="col-md-3">
                                <label for="inputAddress5" class="form-label">GPA</label>
                                <input name="gpa" type="text" class="form-control" id="inputAddres5s" value="{{$student->gpa}}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress5" class="form-label">الجامعة</label>
                                <input name="university" type="text" class="form-control" id="inputAddres5s" value="{{$student->university}}" disabled>
                            </div>
                            <div class="col-md-3">
                                <label for="inputPassword5" class="form-label">الجنسية</label>
                                <input name="nationality" type="text" class="form-control" id="inputPassword5" value="{{$student->nationality}}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="inputState" class="form-label">المؤهل</label>
                                <select name="qualification" id="inputState" class="form-select form-control" disabled>
                                    <option selected value="{{$student->qualification}}">الخدمة : {{$student->qualification}}</option>
                                    <option value="{{$student->qualification}}">تعديل الخدمة؟ </option>
                                    <hr>
                                    <option value="ثانويه عامه">ثانويه عامه</option>
                                    <option value="ثانويه ازهريه">ثانويه ازهريه</option>
                                    <option value="ثانويه فنيه">ثانويه فنيه</option>
                                    <option value="ثانويه صناعيه">ثانويه صناعيه</option>
                                    <option value="ثانويه زراعه">ثانويه زراعه</option>
                                    <option value="Ig">Ig</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="inputPassword5" class="form-label">مكان الاقامة</label>
                                <input name="placeOfResidence" type="text" class="form-control" id="inputPassword5" value="{{$student->placeOfResidence}}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress5" class="form-label">محل الميلاد</label>
                                <input name="placeOfBrith" type="text" class="form-control" id="inputAddres5s" value="{{$student->placeOfBrith}}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress2" class="form-label">تاريخ الميلاد</label>
                                <input name="dataOfBirth" type="date" class="form-control" id="inputAddress2" value="{{$student->dataOfBirth}}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress5" class="form-label">البلد المراد الدراسة بها</label>
                                <select id="inputState" name="CountryToStudyIn" class="form-select form-control" disabled>
                                    <option selected value="{{$student->CountryToStudyIn}}">{{$student->CountryToStudyIn}}</option>
                                    <option value="{{$student->CountryToStudyIn}}">تغير البلد ؟</option>
                                    <hr>
                                    <option value="تركيا">تركيا</option>
                                    <option value="روسيا">روسيا</option>
                                    <option value="بيلا روسيا">بيلا روسيا</option>
                                    <option value="رومانيا">رومانيا</option>
                                    <option value="المانيا">المانيا</option>
                                    <option value="اسبانيا">اسبانيا</option>
                                    <option value="اطاليا">اطاليا</option>
                                    <option value="امريكا">امريكا</option>
                                    <option value="فرنسا">فرنسا</option>
                                    <option value="المجر">المجر</option>
                                    <option value="الصين">الصين</option>
                                    <option value="بولندا">بولندا</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress2" class="form-label">التخصص المراد دراستة</label>
                                <input type="text" name="Specialization" class="form-control" id="inputAddress2" value="{{$student->Specialization}}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress2" class="form-label">الخدمة</label>
                                <select id="inputState" name="service" class="form-select" onchange="this.selectedIndex = 0;">
                                    <option selected value="{{ $student->serviceId }}">{{ $student->service->name }}</option>
                                    @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <script>
                                document.getElementById('inputState').addEventListener('change', function() {
                                    this.value = '{{ $student->serviceId }}'; // Reset to the original value
                                });
                            </script>
                            <div class="col-md-6">
                                <label for="inputAddress5" class="form-label">التكلفة</label>
                                <input name="servicePrice" type="number" class="form-control" id="inputAddres5s" value="{{ $student->servicePrice }}" step="1" min="0" required readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="inputZip" class="form-label">الاجمالي</label>
                                <input type="number" name="total" class="form-control" id="inputZip" value="{{ $student->payment->total }}" step="1" min="0" required readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="inputCity" class="form-label">الدفعة المبدئية</label>
                                <input type="number" name="deposit" class="form-control" id="inputCity1" value="{{ $student->payment->deposit }}" step="1" min="0" required readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="inputState" class="form-label">المتبقي</label>
                                <input type="number" name="remaining" class="form-control" id="inputCity2" value="{{ $student->payment->remaining }}" step="1" min="0" required readonly>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <a href="{{ asset('/' . $student->paper->file) }}" target="_blank" style="color: green;"> <i class="bi bi-file-pdf"></i> الملف المرفوع </a> <br>

                                    <label for="inputCity" class="form-label">الاوراق</label>
                                    <input name="papers" type="file" class="form-control" id="inputCity" accept=".pdf" disabled>
                                    <span style="color: red;">*PDF*</span>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary save" disabled>حفظ</button>
                                <a href="/admin/create/invoice/{{$encryptedId}}" class="btn btn-success" target="_blank"> الفاتورة</a>
                                <button type="button" class="btn btn-primary makeDeposit" data-bs-toggle="modal" data-bs-target="#basicModal" id="makeDeposit" data-Id="{{ $student->id }}">
                                    اضافة دفعة 
                                </button>
                                <a href="/admin/student/payments/{{$encryptedId}}" class="btn btn-success" target="_blank"> تقارير الدفعات</a>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade" id="basicModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" style="align-items: right;">  اضافة دفعة </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{url('/admin/make/deposite')}}" method="post">
                    @csrf
                    <div class="modal-body" style="direction: rtl;">
                        <div class="col-md-12">
                            <label for="inputName5" class="form-label">القيمة</label>
                            <input type="hidden" name="id" id="id">
                            <input name="amount" type="number" class="form-control" id="inputName5" required value="0" min="1">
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
</main>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#srvice-select').on('change', function() {
            var brandId = $(this).val();
            $.ajax({
                url: '{{ route("servicePrice") }}',
                type: 'GET',
                data: {
                    brand_id: brandId
                },
                success: function(data) {

                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('.makeDeposit').on('click', function() {
            let id = $(this).data('id');
            $('#id').val(id);
            $('#basicModal').modal('show');

        });


    });
</script>
@endsection