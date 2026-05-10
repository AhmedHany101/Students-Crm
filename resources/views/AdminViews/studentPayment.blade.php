
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كشف حساب - {{ $student->code }}</title>
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        #invoice {
            padding: 30px;
        }

        .invoice {
            position: relative;
            background-color: #FFF !important;
            min-height: 680px;
            padding: 15px
        }

        .invoice header {
            padding: 10px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #3989c6 !important;
        }

        .invoice .company-details {
            text-align: right !important;
        }

        .invoice .company-details .name {
            margin-top: 0;
            margin-bottom: 0
        }

        .invoice .contacts {
            margin-bottom: 20px
        }

        .invoice .invoice-to {
            text-align: left
        }

        .invoice .invoice-to .to {
            margin-top: 0;
            margin-bottom: 0
        }

        .invoice .invoice-details {
            text-align: right
        }

        .invoice .invoice-details .invoice-id {
            margin-top: 0;
            color: #3989c6 !important;
        }

        .invoice main {
            padding-bottom: 50px
        }

        .invoice main .thanks {
            margin-top: -100px;
            font-size: 2em;
            margin-bottom: 50px
        }

        .invoice main .notices {
            padding-left: 6px;
            border-left: 6px solid #3989c6 !important;
        }

        .invoice main .notices .notice {
            font-size: 1.2em
        }

        .invoice table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 20px
        }

        .invoice table td,
        .invoice table th {
            padding: 15px;
            background: #eee;
            border-bottom: 1px solid #fff !important;
        }

        .invoice table th {
            white-space: nowrap;
            font-weight: 400;
            font-size: 16px
        }

        .invoice table td h3 {
            margin: 0;
            font-weight: 400;
            color: #3989c6;
            font-size: 1.2em
        }

        .invoice table .qty,
        .invoice table .total,
        .invoice table .unit {
            text-align: right;
            font-size: 1.2em
        }

        .invoice table .no {
            color: #fff;
            font-size: 1.6em;
            background: #3989c6 !important;
        }

        .invoice table .unit {
            background: #ddd !important;
        }

        .invoice table .total {
            background: #3989c6 !important;
            color: #fff
        }

        .invoice table tbody tr:last-child td {
            border: none
        }

        .invoice table tfoot td {
            background: 0 0;
            border-bottom: none;
            white-space: nowrap;
            text-align: right;
            padding: 10px 20px;
            font-size: 1.2em;
            border-top: 1px solid #aaa !important;
        }

        .invoice table tfoot tr:first-child td {
            border-top: none
        }

        .invoice table tfoot tr:last-child td {
            color: #3989c6;
            font-size: 1.4em;
            border-top: 1px solid #3989c6 !important;
        }

        .invoice table tfoot tr td:first-child {
            border: none
        }

        .invoice footer {
            width: 100%;
            text-align: center;
            color: #777;
            border-top: 1px solid #aaa !important;
            padding: 8px 0
        }

        @media print {
            .invoice {
                font-size: 11px !important;
                overflow: hidden !important
            }

            .invoice footer {
                position: absolute;
                bottom: 10px;
                page-break-after: always
            }

            .invoice>div:last-child {
                page-break-before: always
            }
        }

        @media print {
            @page {
                margin: 0;
            }

            body {
                margin: 0;
                padding: 0;
                overflow: hidden;
                /* Prevent any overflow that may cause extra pages */
            }

            #header,
            #footer,
            .no-print {
                display: none;
            }

            /* Prevent page breaks within content */
            .content {
                page-break-inside: avoid;
                background-color: #3989c6 !important;
            }

            /* Optionally, prevent breaking at specific elements */
            .no-break {
                page-break-after: avoid;
            }

            #pdfButton {
                display: none;
            }
        }


        #invoice {
    font-size: 12px; /* Default font size */
    line-height: 1.2; /* Default line height */
    padding: 10px; /* Default padding */
    page-break-inside: avoid; /* Avoid breaks inside content */
    height: 100vh; /* Set height to fit one page */
    overflow: hidden; /* Hide any overflow */
}

/* Media Queries for Mobile Responsiveness */
@media (max-width: 768px) {
    #invoice {
        font-size: 10px; /* Smaller font size for mobile */
        line-height: 1.2; /* Maintain line height */
        padding: 5px; /* Reduced padding for mobile */
        height: auto; /* Allow height to adjust based on content */
        overflow: visible; /* Allow overflow to show content */
    }

    .save-button {
        width: 100%; /* Full-width button for better usability */
        font-size: 14px; /* Adjusted button text size */
    }

    /* Other mobile styles as needed */
}

        .save-button {
            margin: 20px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .save-button:hover {
            background-color: #0056b3;
        }
        
    </style>

</head>

<body>
    <div id="invoice">
        </style>
        <button class="save-button" id="pdfButton" onclick="saveAsPDF()">حفظ pdf</button>
        <script>
            function saveAsPDF() {
                const element = document.getElementById('contentToSave');
                const button = document.getElementById('pdfButton');
                const studentName = "{{ $student->studentName }}"; // Server-side variable


                // Hide the button
                button.style.display = 'none';
                const opt = {
                    margin: 1,
                    filename: `${studentName}.pdf`, // Use the student name
                    image: {
                        type: 'jpeg',
                        quality: 0.98
                    },
                    html2canvas: {
                        scale: 2
                    },
                    jsPDF: {
                        unit: 'in',
                        format: 'letter',
                        orientation: 'portrait'
                    }
                };

                // Generate the PDF
                html2pdf()
                    .from(element)
                    .set(opt)
                    .save()
                    .then(() => {
                        // Show the button again
                        button.style.display = 'block';
                    })
                    .catch(err => {
                        // Show the button again in case of error
                        button.style.display = 'block';
                        console.error('Error generating PDF:', err);
                    });
            }
        </script>

            @php $userName=auth()->user()->name;
            @endphp
        <div class="invoice overflow-auto" id="contentToSave">
            <div style="min-width: 600px">
                <header>
                    <div class="row">
                        <div class="col">
                            <img src="{{ asset('stepLogo.jpg') }}" alt="laravel daily" width="140px" height="100px" />
                        </div>
                        <div class="col company-details">
                            <h2 class="name">
                                <a target="_blank" href="">
                                    STEP
                                </a>
                            </h2>
                            <div style="font-weight: bold;">Commercial Register : 235768</div>
                            <div style="font-weight: bold;">Tax Card : 866-233-764</div>
                            <!-- <div>company@example.com</div> -->
                        </div>
                    </div>
                </header>
                <main>
                    <div class="row contacts">
                        <div class="col invoice-to" style="direction: rtl;">
                            <h1 class="invoice-id" style="color: #3989c6;">كشف حساب </h1>
                            <div class="date">الموظف  : {{$userName}}</div>

                        </div>
                        <div class="col invoice-details">
                            <div class="text-gray-light" style="font-weight: bold;">كشف حساب مقدمة الي : {{ $student->studentName }}</div>
                            <div class="address" style="font-weight: bold;">مكان الإقامة : {{ $student->placeOfResidence }}</div>
                            <div class="email" style="font-weight: bold;">المؤهل : {{ $student->qualification }}</div>
                        </div>
                    </div>
                    <table border="0" cellspacing="0" cellpadding="0">
                        <thead>
                            <tr>
                                <th class="text-left">الدفعة</th>
                                <th class="text-right">التاريخ</th>
                                <th class="text-right">اسم منفذ العملية</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($studentPayment as $item)
                            <tr>
                                <td class="text-left">
                                    <h3>
                                        {{$item->amount}}
                                    </h3>

                                </td>
                                <td class="unit"> {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</td>
                                <td class="qty">{{$item->userName}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2">Total</td>
                                <td>{{$student->payment->total}}</td>
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2">Deposit</td>
                                <td>{{$student->payment->deposit}}</td>
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2">Remaining</td>
                                <td>{{$student->payment->remaining}}</td>
                            </tr>
                        </tfoot>
                    </table>

                </main>
                <footer>
                    <img src="{{ asset('qr1.jpg') }}" alt="laravel daily" width="100px" height="100px" />
                    <img src="{{ asset('qr2.jpg') }}" alt="laravel daily" width="100px" height="100px" />
                    <br>
                    <span style="color: black;">تاريخ الطباعة : {{ date('d/m/Y') }}</span>
                </footer>
            </div>
            <!--DO NOT DELETE THIS div. IT is responsible for showing footer always at the bottom-->
            <div></div>
        </div>
    </div>
</body>

</html>
