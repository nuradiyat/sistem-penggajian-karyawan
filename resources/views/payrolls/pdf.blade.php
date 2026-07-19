<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Slip Penggajian</title>

    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
            line-height: 1.4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            color: #2563eb;
            font-size: 22px;
        }

        .header p {
            margin: 2px 0;
            color: #555;
            font-size: 11px;
        }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .info td {
            padding: 3px 0;
            vertical-align: top;
        }

        .salary-table {
            margin-top: 15px;
        }

        .salary-table th {
            background: #2563eb;
            color: white;
            border: 1px solid #ccc;
            padding: 7px;
            font-size: 11px;
        }

        .salary-table td {
            border: 1px solid #ccc;
            padding: 7px;
        }

        .text-right {
            text-align: right;
        }

        .total {
            background: #f3f4f6;
            font-weight: bold;
        }

        @page {
            margin: 20px 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }

        .salary-table {
            margin-bottom: 80px;
        }

        .signature {
            width: 100%;
            margin-top: 90px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .signature td {
            width: 50%;
            text-align: center;
            vertical-align: bottom;
        }

        .space-sign {
            height: 75px;
        }

        .line {
            display: inline-block;
            width: 180px;
            border-top: 1px solid #000;
        }

        .footer {
            margin-top: 25px;
            border-top: 1px solid #ccc;
            padding-top: 8px;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
    </style>

</head>

<body>

    <div class="header">

        <h2>PT CONTOH MAJU BERSAMA</h2>

        <p>Jl. Contoh No.123, Tangerang Selatan</p>

        <p>Email : hrd@perusahaan.com</p>

    </div>

    <div class="title">

        SLIP PENGGAJIAN KARYAWAN

    </div>

    <table class="info">

        <tr>

            <td width="18%">Nama</td>
            <td width="2%">:</td>
            <td width="30%">{{ $payroll->employee->full_name }}</td>

            <td width="18%">Periode</td>
            <td width="2%">:</td>
            <td>
                {{ \Carbon\Carbon::parse($payroll->payroll_period)->translatedFormat('F Y') }}
            </td>

        </tr>

        <tr>

            <td>NIK</td>
            <td>:</td>
            <td>{{ $payroll->employee->employee_number }}</td>

            <td>Jabatan</td>
            <td>:</td>
            <td>{{ $payroll->employee->position->name }}</td>

        </tr>

        <tr>

            <td>Status</td>
            <td>:</td>
            <td colspan="4">

                <span class="badge">

                    SUDAH DIBAYARKAN

                </span>

            </td>

        </tr>

    </table>

    <table class="salary-table">

        <thead>

            <tr>

                <th>Keterangan</th>

                <th width="180">Jumlah</th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td>Gaji Pokok</td>

                <td class="text-right">

                    Rp {{ number_format($payroll->basic_salary, 0, ',', '.') }}

                </td>

            </tr>

            <tr>

                <td>Tunjangan</td>

                <td class="text-right">

                    Rp {{ number_format($payroll->allowance, 0, ',', '.') }}

                </td>

            </tr>

            <tr>

                <td>Bonus</td>

                <td class="text-right">

                    Rp {{ number_format($payroll->bonus, 0, ',', '.') }}

                </td>

            </tr>

            <tr>

                <td>Lembur</td>

                <td class="text-right">

                    Rp {{ number_format($payroll->overtime, 0, ',', '.') }}

                </td>

            </tr>

            @foreach ($payroll->payrollDeductions as $item)
                <tr>

                    <td>

                        Potongan - {{ $item->deduction->name }}

                    </td>

                    <td class="text-right">

                        - Rp {{ number_format($item->amount, 0, ',', '.') }}

                    </td>

                </tr>
            @endforeach

            <tr class="total">

                <td>Total Potongan</td>

                <td class="text-right">

                    Rp {{ number_format($payroll->total_deduction, 0, ',', '.') }}

                </td>

            </tr>

            <tr class="total">

                <td style="font-size:13px">

                    TOTAL GAJI BERSIH

                </td>

                <td class="text-right" style="font-size:13px;color:#16a34a">

                    Rp {{ number_format($payroll->total_salary, 0, ',', '.') }}

                </td>

            </tr>

        </tbody>

    </table>

    <table class="signature">

        <tr>

            <td width="50%">

                Mengetahui,

                <br>

                Administrator

            </td>

            <td width="50%">

                Tangerang,

                {{ now()->translatedFormat('d F Y') }}

                <br>

                Pimpinan

            </td>

        </tr>

        <tr>

            <td class="space-sign"></td>

            <td class="space-sign"></td>

        </tr>

        <tr>

            <td>

                <span class="line"></span>

            </td>

            <td>

                <span class="line"></span>

            </td>

        </tr>

    </table>

    <div class="footer">

        Dokumen ini dibuat otomatis oleh Sistem Informasi Penggajian.

        <br>

        Dicetak pada {{ now()->format('d-m-Y H:i') }} WIB

    </div>

</body>

</html>
