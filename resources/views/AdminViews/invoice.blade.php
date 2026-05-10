<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة - {{ $invoice->code }}</title>
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        #invoice {
            padding: 30px;
            background: white;
            margin: 20px auto;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 80%; /* Adjust width for better print layout */
        }

        header {
            border-bottom: 2px solid #3989c6;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .company-details, .invoice-details, .invoice-to {
            text-align: left;
        }

        .company-details .name {
            font-size: 1.5em;
            font-weight: bold;
            color: #3989c6;
        }

        .invoice-id {
            font-size: 1.5em;
            color: #3989c6;
        }

        main {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th, table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 1em; /* Base font size */
        }

        table th {
            background: #3989c6;
            color: white;
        }

        table tfoot td {
            font-weight: bold;
            background: #f1f1f1;
        }

        footer {
            text-align: center;
            font-size: 0.9em;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        @media print {
            body {
                background: none;
                -webkit-print-color-adjust: exact; /* Ensure colors are printed correctly */
            }

            #invoice {
                width: 100%; /* Full width for printing */
                margin: 0; /* Remove margin for print */
                border: none; /* Remove border for print */
            }

            table th, table td {
                font-size: 1.2em; /* Increase font size for print */
            }

            footer {
                font-size: 0.8em; /* Adjust footer font size for print */
            }

            /* Hide any buttons or elements not needed in print */
            #pdfButton {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div id="invoice">
        @php
            $encryptedId = Crypt::encryptString($invoice->id);
            $userName = auth()->user()->name;
        @endphp

        <header>
            <div class="row">
                <div class="col">
                    <img src="{{ asset('stepLogo.jpg') }}" alt="Company Logo" width="140px" height="100px" />
                </div>
                <div class="col company-details">
                    <h2 class="name">STEP</h2>
                    <div>Commercial Register: 235768</div>
                    <div>Tax Card: 866-233-764</div>
                </div>
            </div>
        </header>

        <main>
            <div class="row contacts">
                <div class="col invoice-to" style="direction: rtl;" lang="ar">
                    <h3 class="invoice-id">{{ $invoice->code }}</h3>
                    <div>تاريخ اصدار الفاتورة: {{ \Carbon\Carbon::parse($invoice->created_at)->format('d/m/Y') }}</div>
                    <div>الموظف: {{ $userName }}</div>
                </div>
                <div class="col invoice-details">
                    <div>فاتورة مقدمة الي: {{ $invoice->studentName }}</div>
                    <div>مكان الإقامة: {{ $invoice->placeOfResidence }}</div>
                    <div>المؤهل: {{ $invoice->qualification }}</div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Country To Study In</th>
                        <th>Specialization</th>
                        <th>Service Name</th>
                        <th>Service Price</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $invoice->CountryToStudyIn }}</td>
                        <td>{{ $invoice->Specialization }}</td>
                        <td>{{ $invoice->service->name }}</td>
                        <td>{{ $invoice->servicePrice }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2"></td>
                        <td>Total</td>
                        <td>{{ $invoice->payment->total }}</td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td>Deposit</td>
                        <td>{{ $invoice->payment->deposit }}</td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td>Remaining</td>
                        <td>{{ $invoice->payment->remaining }}</td>
                    </tr>
                </tfoot>
            </table>
        </main>

        <footer>
            <div>العنوان: (20أ - عمارات العبور - ش صلاح سالم - مصر الجديده)</div>
            <div>تاريخ الطباعة: {{ date('d/m/Y') }}</div>
            <img src="{{ asset('qr1.jpg') }}" alt="QR Code 1" width="170px" height="160px" />
            <img src="{{ asset('qr2.jpg') }}" alt="QR Code 2" width="170px" height="160px" />
        </footer>
    </div>
</body>

</html>