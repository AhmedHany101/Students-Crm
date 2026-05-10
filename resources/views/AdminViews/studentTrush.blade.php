@extends('layouts.layout')
@section('layout')
<main id="main" class="main">
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <h5 class="card-title" style="text-align: right;">الطلاب المحذفين</h5>
                      
                        <!-- Table with stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">تاريخ الحذف</th>
                                    <th scope="col">اسم الطالب</th>
                                    <th scope="col">كود الطالب</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                @php $encryptedId = Crypt::encryptString($student->id);
                                @endphp
                                <tr>
                                <td>{{ \Carbon\Carbon::parse($student['created_at'])->format('d/m/Y') }}</td>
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