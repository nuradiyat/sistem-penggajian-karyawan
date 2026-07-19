<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Slip Penggajian</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            color: #2563eb;
            font-size: 22px;
        }

        .header p {
            margin: 2px;
            color: #555;
        }

        .title {
            text-align: center;
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info td {
            padding: 6px 0;
        }

        .salary-table {
            margin-top: 20px;
        }

        .salary-table th {
            background: #2563eb;
            color: white;
            border: 1px solid #ccc;
            padding: 8px;
        }

        .salary-table td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        .text-right {
            text-align: right;
        }

        .total {
            background: #f3f4f6;
            font-weight: bold;
        }

        .signature {
            margin-top: 70px;
            width: 100%;
        }

        .signature td {
            width: 50%;
            text-align: center;
        }

        .sign-space {
            height: 80px;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            font-size: 11px;
            color: gray;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .badge {
            background: #16a34a;
            color: white;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 11px;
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
            <td width="22%">Nama Karyawan</td>
            <td width="3%">:</td>
            <td>{{ $payroll->employee->full_name }}</td>

            <td width="20%">Periode</td>
            <td width="3%">:</td>
            <td>{{ \Carbon\Carbon::parse($payroll->payroll_period)->translatedFormat('F Y') }}</td>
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

            <td>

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

                <td>Total Gaji Bersih</td>

                <td class="text-right">

                    Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}

                </td>

            </tr>

        </tbody>

    </table>

    <table class="signature">

        <tr>

            <td>

                Mengetahui,

                <br>

                Administrator

            </td>

            <td>

                Disetujui,

                <br>

                Pimpinan

            </td>

        </tr>

        <tr>

            <td class="sign-space"></td>

            <td class="sign-space"></td>

        </tr>

        <tr>

            <td>

                _______________________

            </td>

            <td>

                _______________________

            </td>

        </tr>

    </table>

    <div class="footer">

        Dokumen ini dibuat otomatis oleh Sistem Informasi Penggajian.

        <br>

        Dicetak pada :

        {{ now()->format('d-m-Y H:i') }} WIB

    </div>

</body>

</html>
