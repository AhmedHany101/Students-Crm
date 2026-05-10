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
            <div class="col-lg-12" style="direction: rtl;">
                <div class="row">
                    <!-- Sales Card -->
                    <div class="col-xxl-4 col-md-4">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title">اجمالي عمليات الايداع</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    </div>
                                    <div class="ps-3">
                                        <h3>{{$deposit}}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-4">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title">المبالغ غير المسددة</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    </div>
                                    <div class="ps-3">
                                        <h3>{{$Remaining}}</h3>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-4">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title">اجمالي عمليات السحب</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    </div>
                                    <div class="ps-3">
                                        <h3>{{$withdraw}}</h3>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-4">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title"> صافي ارباح</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    </div>
                                    <div class="ps-3">
                                        <h3>{{$total}}</h3>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <form action="{{ route('monyReportsFilter') }}" method="GET" class="mb-4">
                    <div class="row mb-3 align-items-end">
                    <div class="col-md-4">
                            <label for="to_date" class="form-label">الي تاريخ</label>
                            <input type="date" name="to_date" id="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="from_date" class="form-label">من تاريخ</label>
                            <input type="date" name="from_date" id="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                     
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">تصفية</button>
                        </div>
                    </div>
                </form>
                <div class="card">
                    <div class="card-body table-responsive">
                        <h5 class="card-title" style="text-align: right;">التقارير المالية</h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#basicModal">
                            عملية سحب
                        </button>
                        <div class="modal fade" id="basicModal" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" style="align-items: right;"> عملية سحب </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{url('/admin/make/withdraw')}}" method="post">
                                        @csrf
                                        <div class="modal-body" style="direction: rtl;">
                                            <div class="col-md-12">
                                                <label for="inputName5" class="form-label">القيمة</label>
                                                <input name="amount" type="number" class="form-control" id="inputName5" required value="0" min="1">
                                            </div>
                                            <div class="col-md-12">
                                                <label for="inputName5" class="form-label"> الوصف</label>
                                                <input name="description" type="text" class="form-control" id="inputName5" required>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="inputAddress5" class="form-label">البند</label>
                                                <select id="inputState" name="title" class="form-select form-control">
                                                    <option value="مصروفات شخصية" > سحب مصروفات شخصية </option>
                                                    <option value="مصروف"> سحب مصروفات</option>
                                                </select>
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
                                    <th scope="col">حذف (عمليات السحب)</th>
                                    <th scope="col">اسم منفذ العملية</th>
                                    <th scope="col">التاريخ</th>
                                    <th scope="col">الوصف</th>
                                    <th scope="col">القيمة</th>
                                    <th scope="col">البند</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($all_transactions as $transaction)
                                @php
                                $transactionId = Crypt::encryptString($transaction->id);
                                $encryptedId = Crypt::encryptString($transaction->studentId);
                                @endphp
                                <tr>
                                    @if($transaction->studentId == null)
                                    <td>
                                        <a href="/admin/delete/withdraw/{{$transactionId}}" type="button" class="btn btn-danger" onclick="return confirmDelete();"> حذف </a>
                                    </td>
                                    <script>
                                        function confirmDelete() {
                                            return confirm('هل أنت متأكد أنك تريد حذف هذا العملية');
                                        }
                                    </script>
                                    @else
                                    <td>
                                        <a href="#" class="btn btn-danger disabled" aria-disabled="true" tabindex="-1">حذف</a>
                                    </td>
                                    @endif

                                    <td>{{$transaction['userName'] }}</td>
                                    <td>{{ \Carbon\Carbon::parse($transaction['created_at'])->format('d/m/Y') }}</td>
                                    <td>{{$transaction['description'] }}</td>
                                    <td>{{$transaction['amount'] }}</td>
                                    @if($transaction->studentId != null)
                                    <td> <a href="/admin/edite/student/{{$encryptedId}}">
                                            {{$transaction['title'] }}
                                        </a></td>

                                    @else
                                    <td>{{$transaction['title'] }}</td>
                                    @endif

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
@endsection