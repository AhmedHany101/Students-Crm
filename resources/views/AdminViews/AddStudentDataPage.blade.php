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
                    <div class="card-body">
                        <h5 class="card-title">اضف بينات الطالب</h5>
                        <form class="row g-3" action="{{url('/admin/save/student/data')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="col-md-3">
                                <label for="inputName5" class="form-label">اسم الطالب</label>
                                <input name="studentName" type="text" class="form-control" id="inputName5">
                            </div>
                            <div class="col-md-3">
                                <label for="inputName5" class="form-label">البريد الالكتروني</label>
                                <input name="email" type="text" class="form-control" id="inputName5">
                            </div>
                            <div class="col-md-3">
                                <label for="inputName5" class="form-label">رقم التيليفون</label>
                                <input name="phone" type="text" class="form-control" id="inputName5">
                            </div>
                            <div class="col-md-3">
                                <label for="inputName5" class="form-label">رقم جواز السفر</label>
                                <input name="passport_number" type="text" class="form-control" id="inputName5">
                            </div>
                            <div class="col-md-3">
                                <label for="inputState" class="form-label">المؤهل</label>
                                <select name="qualification" id="inputState" class="form-select">
                                    <option selected>اختيار...</option>
                                    <option value="ثانويه عامه">ثانويه عامه</option>
                                    <option value="ثانويه ازهريه">ثانويه ازهريه</option>
                                    <option value="ثانويه فنيه">ثانويه فنيه</option>
                                    <option value="ثانويه صناعيه">ثانويه صناعيه</option>
                                    <option value="ثانويه زراعه">ثانويه زراعه</option>
                                    <option value="Ig">Ig</option>
                                    <option value="اخر">اخر</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="inputPassword5" class="form-label">الجنسية</label>
                                <input name="nationality" type="text" class="form-control" id="inputPassword5">
                            </div>
                            <div class="col-md-3">
                                <label for="inputPassword5" class="form-label">مكان الاقامة</label>
                                <input name="placeOfResidence" type="text" class="form-control" id="inputPassword5">
                            </div>
                            <div class="col-md-3">
                                <label for="inputAddress5" class="form-label">محل الميلاد</label>
                                <input name="placeOfBrith" type="text" class="form-control" id="inputAddres5s">
                            </div>
                            
                            <div class="col-md-3">
                                <label for="inputAddress2" class="form-label">تاريخ الميلاد</label>
                                <input name="dataOfBirth" type="date" class="form-control" id="inputAddress2">
                            </div>
                            <div class="col-md-3">
                                <label for="inputAddress5" class="form-label">GPA</label>
                                <input name="gpa" type="text" class="form-control" id="inputAddres5s">
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress5" class="form-label">الجامعة</label>
                                <input name="university" type="text" class="form-control" id="inputAddres5s">
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress5" class="form-label">البلد المراد الدراسة بها</label>
                                <select id="inputState" name="CountryToStudyIn" class="form-select">
                                    <option selected>اختيار...</option>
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
                                    <option value="اخر">اخر</option>

                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress2" class="form-label">التخصص المراد دراستة</label>
                                <input type="text" name="Specialization" class="form-control" id="inputAddress2">
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress2" class="form-label">الخدمة</label>
                                <select id="service-select" name="service" class="form-select">
                                    <option selected>اختيار...</option>
                                    @foreach($services as $service)
                                    <option value="{{$service->id}}">{{$service->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="inputAddress5" class="form-label">التكلفة</label>
                                <input name="servicePrice" type="number" class="form-control" id="inputAddress5" value="0" step="1" min="0" required>
                            </div>
                            <div class="col-md-4">
                                <label for="inputZip" class="form-label">الاجمالي</label>
                                <input type="number" name="total" class="form-control" id="inputZip" value="0" step="1" min="0" required>
                            </div>
                            <div class="col-md-4">
                                <label for="inputCity1" class="form-label">الدفعة المبدئية</label>
                                <input type="number" name="deposit" class="form-control" id="inputCity1" value="0" step="1" min="0" required>
                            </div>
                            <div class="col-md-4">
                                <label for="inputCity2" class="form-label">المتبقي</label>
                                <input type="number" name="remaining" class="form-control" id="inputCity2" value="0" step="1" min="0" required readonly>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <label for="inputCity" class="form-label">الاوراق</label>
                                    <input name="papers" type="file" class="form-control" id="inputCity" accept=".pdf">
                                    <span style="color: red;">*PDF*</span>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">حفظ</button>
                                <button type="reset" class="btn btn-secondary">مسح</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#service-select').on('change', function() {
            var serviceId = $(this).val();
            $.ajax({
                url: '{{ route("servicePrice") }}', // Update with your actual route 
                type: 'GET',
                data: {
                    service_id: serviceId
                },
                success: function(data) {
                    // Assuming the response contains the price
                    $('#inputAddress5').val(data.price);
                    $('#inputZip').val(data.price); 
                    $('#inputCity2').val(data.price); 
                    // Set the price in the input field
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
        // Update total when service price is changed
        $('#inputAddress5').on('input', function() {
            var servicePrice = parseFloat($(this).val()) || 0; // Get the service price or 0
            var totalInput = $('#inputZip');
            totalInput.val(servicePrice); // Set total to service price
        });

        // If you want to allow manual entry in the total field, you can also listen for changes there:
        $('#inputZip').on('input', function() {
            var total = parseFloat($(this).val()) || 0; // Get the total or 0
            $('#inputAddress5').val(total); // Optionally sync back to service price
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Update remaining when deposit is changed
        $('#inputCity1').on('input', function() {
            var total = parseFloat($('#inputZip').val()) || 0; // Total from the total input
            var deposit = parseFloat($(this).val()) || 0; // Deposit from the deposit input
            var remaining = total - deposit; // Calculate remaining

            // Set the remaining value
            $('#inputCity2').val(remaining < 0 ? 0 : remaining); // Ensure remaining is not negative
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Update remaining when deposit is changed
        $('#inputCity1').on('input', function() {
            var total = parseFloat($('#inputZip').val()) || 0; // Total from the total input
            var deposit = parseFloat($(this).val()) || 0; // Deposit from the deposit input
            
            // Check if deposit is greater than total
            if (deposit > total) {
                alert('الدفعة المبدئية لا يمكن أن تكون أكبر من الاجمالي.'); // Alert message
                $(this).val(total); // Set deposit to total
                deposit = total; // Update deposit to total for remaining calculation
            }

            var remaining = total - deposit; // Calculate remaining
            
            // Set the remaining value
            $('#inputCity2').val(remaining < 0 ? 0 : remaining); // Ensure remaining is not negative
        });
    });
</script>
@endsection