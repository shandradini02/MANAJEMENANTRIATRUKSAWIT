



<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Laporan Antrian Truk Sawit
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111;
            font-size: 12px;
            margin: 0;
            background: white;
        }

        .container {
            width: 100%;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #111;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }

        .header h2 {
            margin: 4px 0;
            font-size: 15px;
            font-weight: normal;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 11px;
        }

        .periode {
            text-align: center;
            margin-bottom: 18px;
        }

        .periode strong {
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #eeeeee;
            font-weight: bold;
            text-align: center;
        }

        th,
        td {
            border: 1px solid #555;
            padding: 6px 5px;
            vertical-align: middle;
        }

        td.center {
            text-align: center;
        }

        td.right {
            text-align: right;
        }

        .footer {
            margin-top: 35px;
            display: flex;
            justify-content: flex-end;
        }

        .signature {
            width: 220px;
            text-align: center;
        }

        .signature-space {
            height: 65px;
        }

        .print-button {
            position: fixed;
            right: 20px;
            top: 20px;
            border: none;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        @media print {

            @page {
                size: A4 landscape;
                margin: 12mm;
            }

            body {
                font-size: 10px;
            }

            .container {
                padding: 0;
            }

            .print-button {
                display: none;
            }

            .header h1 {
                font-size: 18px;
            }

            .header h2 {
                font-size: 13px;
            }

            th,
            td {
                padding: 5px 4px;
            }

            tr {
                page-break-inside: avoid;
            }

        }

    </style>

</head>

<body>

<button class="print-button"
        onclick="window.print()">

    Cetak

</button>

<div class="container">

    <div class="header">

        <h1>
            MANAJEMEN ANTRIAN TRUK SAWIT
        </h1>

        <h2>
            LAPORAN OPERASIONAL ANTRIAN TRUK
        </h2>

        <p>
            Laporan Aktivitas Operasional
        </p>

    </div>

    <div class="periode">

        <strong>
            Periode:
            {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }}
            s/d
            {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}
        </strong>

    </div>

    <table>

        <thead>

            <tr>

                <th width="35">
                    No
                </th>

                <th>
                    Tanggal
                </th>

                <th>
                    No. Antrian
                </th>

                <th>
                    Sopir
                </th>

                <th>
                    Nomor Polisi
                </th>

                <th>
                    Lokasi
                </th>

                <th>
                    Jam Masuk
                </th>

                <th>
                    Berat Bersih
                </th>

                <th>
                    Status
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($data as $item)

                <tr>

                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                    </td>

                    <td class="center">
                        {{ $item->nomor_antrian }}
                    </td>

                    <td>
                        {{ optional($item->sopir)->nama ?? '-' }}
                    </td>

                    <td class="center">
                        {{ optional($item->truk)->nomor_polisi ?? '-' }}
                    </td>

                    <td>
                        {{ optional($item->lokasi)->nama_lokasi ?? '-' }}
                    </td>

                    <td class="center">

                        {{ $item->jam_masuk
                            ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i')
                            : '-' }}

                    </td>

                    <td class="right">

                        @if(optional($item->timbangan)->berat_bersih)

                            {{ number_format(
                                $item->timbangan->berat_bersih,
                                0,
                                ',',
                                '.'
                            ) }}
                            Kg

                        @else
                            -
                        @endif

                    </td>

                    <td class="center">
                        {{ ucfirst($item->status) }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="9"
                        class="center">

                        Tidak ada data pada periode laporan.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">

        <div class="signature">

            <div>
                Mengetahui,
            </div>

            <div class="signature-space"></div>

            <strong>
                {{ auth()->user()->name ?? 'Petugas' }}
            </strong>

            <div>
                Pegawai
            </div>

        </div>

    </div>

</div>

<script>
    window.onload = function () {
        window.print();
    };
</script>

</body>

</html>
