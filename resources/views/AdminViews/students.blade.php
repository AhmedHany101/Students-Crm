@extends('layouts.layout')
@section('layout')
<main id="main" class="main">
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <h5 class="card-title" style="text-align: right;">بينات الخدمات</h5>
                        <a href="/admin/student/add" type="button" class="btn btn-primary">
                            اضافة طالب
                        </a>
                        <!-- Table with stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>حذف</th>
                                    <th scope="col">عرض</th>
                                    <th>فاتورة</th>
                                    <th scope="col">المتبقي</th>
                                    <th scope="col">اسم الطالب</th>
                                    <th scope="col">كود الطالب</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                @php $encryptedId = Crypt::encryptString($student->id);
                                @endphp
                                <tr>
                                    <td>
                                        <a href="/admin/change/student/statues/{{$encryptedId}}" type="button" class="btn btn-danger" onclick="return confirmDelete();"> حذف </a>
                                    </td>
                                    <script>
                                        function confirmDelete() {
                                            return confirm('هل أنت متأكد أنك تريد حذف هذا الطالب');
                                        }
                                    </script>
                                    <td> <a href="/admin/edite/student/{{$encryptedId}}" class="btn btn-warning" style="column-rule: white;"> عرض </a></td>
                                    <td> <a href="/admin/create/invoice/{{$encryptedId}}" class="btn btn-success" target="_blank">اصدار فاتورة</a>

                                    </td>
                                    <td>{{$student->payment->remaining}}</td>
                                    <td>{{$student->studentName}}</td>
                                    <td>{{$student->code}}</td>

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