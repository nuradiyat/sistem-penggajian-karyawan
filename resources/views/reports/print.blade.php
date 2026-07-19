<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan Penggajian</title>

    <style>
        * {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        body {
            margin: 30px;
        }

        h1,
        h2,
        h3,
        p {
            margin: 0;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 22px;
        }

        .header p {
            margin-top: 3px;
            color: #555;
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
        }

        .title h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .filter {
            margin-bottom: 15px;
        }

        .filter table {
            width: 100%;
        }

        .filter td {
            padding: 3px 0;
        }

        table.report {
            width: 100%;
            border-collapse: collapse;
        }

        table.report th {
            background: #2563eb;
            color: white;
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        table.report td {
            border: 1px solid #000;
            padding: 6px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            margin-top: 20px;
            width: 100%;
        }

        .summary td {
            padding: 6px;
        }

        .signature {
            width: 100%;
            margin-top: 45px;
        }

        .signature td {
            width: 50%;
            text-align: center;
        }

        .space-sign {
            height: 70px;
        }

        .line {
            display: inline-block;
            width: 180px;
            border-top: 1px solid #000;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #ccc;
            padding-top: 8px;
        }
    </style>

</head>

<body>

    {{-- Header --}}

    <div class="header">

        <h2>PT CONTOH MAJU BERSAMA</h2>

        <p>Jl. Contoh No.123 Tangerang Selatan</p>

        <p>Email : hrd@contoh.com</p>

    </div>

    {{-- Judul --}}

    <div class="title">

        <h3>LAPORAN PENGGAJIAN KARYAWAN</h3>

        <p>

            Dicetak :
            {{ now()->translatedFormat('d F Y') }}

        </p>

    </div>

    {{-- Filter --}}

    <div class="filter">

        <table>

            <tr>

                <td width="120">

                    Bulan

                </td>

                <td width="10">

                    :

                </td>

                <td>

                    {{ request('month') ? DateTime::createFromFormat('!m', request('month'))->format('F') : 'Semua Bulan' }}

                </td>

            </tr>

            <tr>

                <td>

                    Tahun

                </td>

                <td>

                    :

                </td>

                <td>

                    {{ request('year') ?? 'Semua Tahun' }}

                </td>

            </tr>

        </table>

    </div>

    {{-- Table --}}

    <table class="report">

        <thead>

            <tr>

                <th width="40">No</th>

                <th>NIK</th>

                <th>Nama Karyawan</th>

                <th>Jabatan</th>

                <th>Periode</th>

                <th>Total Gaji</th>

            </tr>

        </thead>

        <tbody>

            @php

                $grandTotal = 0;

            @endphp

            @forelse($reports as $report)
                @php

                    $grandTotal += $report->total_salary;

                @endphp

                <tr>

                    <td class="text-center">

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $report->employee->employee_number }}

                    </td>

                    <td>

                        {{ $report->employee->full_name }}

                    </td>

                    <td>

                        {{ $report->employee->position->name }}

                    </td>

                    <td class="text-center">

                        {{ \Carbon\Carbon::parse($report->payroll_period)->translatedFormat('F Y') }}

                    </td>

                    <td class="text-right">

                        Rp {{ number_format($report->total_salary, 0, ',', '.') }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center">

                        Tidak ada data.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

    {{-- Ringkasan --}}

    <table class="summary">

        <tr>

            <td width="70%"></td>

            <td>

                <strong>Total Data</strong>

            </td>

            <td width="20" class="text-center">

                :

            </td>

            <td class="text-right">

                {{ $reports->count() }}

            </td>

        </tr>

        <tr>

            <td></td>

            <td>

                <strong>Total Pengeluaran Gaji</strong>

            </td>

            <td class="text-center">

                :

            </td>

            <td class="text-right">

                <strong>

                    Rp {{ number_format($grandTotal, 0, ',', '.') }}

                </strong>

            </td>

        </tr>

    </table>

    {{-- Tanda tangan --}}

    <table class="signature">

        <tr>

            <td>

                Mengetahui,

                <br>

                Administrator

            </td>

            <td>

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

    {{-- Footer --}}

    <div class="footer">

        Dokumen ini dibuat otomatis oleh Sistem Informasi Penggajian.

        <br>

        Dicetak pada {{ now()->format('d-m-Y H:i') }} WIB

    </div>

</body>

</html>
