```blade
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice Pinjaman Kendaraan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #333;
        }

        h1,h2,h3,h4,h5,p{
            margin:0;
        }

        .header{
            border-bottom:2px solid #000;
            padding-bottom:15px;
            margin-bottom:25px;
        }

        .header table{
            border:none;
        }

        .header td{
            border:none;
            padding:0;
        }

        .title{
            font-size:24px;
            font-weight:bold;
        }

        .subtitle{
            color:#666;
            font-size:12px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        th{
            background:#f2f2f2;
            text-align:left;
        }

        th,td{
            border:1px solid #ccc;
            padding:8px;
        }

        .section{
            margin-top:20px;
        }

        .section-title{
            font-size:15px;
            font-weight:bold;
            margin-bottom:8px;
        }

        .text-right{
            text-align:right;
        }

        .total{
            background:#f8f8f8;
            font-size:15px;
            font-weight:bold;
        }

        .footer{
            margin-top:60px;
        }

        .signature{
            width:45%;
            display:inline-block;
            text-align:center;
        }

        .line{
            margin-top:70px;
            border-top:1px solid #000;
            width:80%;
            margin-left:auto;
            margin-right:auto;
        }

    </style>
</head>

<body>

<div class="header">

    <table>
        <tr>
            <td width="70%">
                <div class="title">
                    PINJAMAN KENDARAAN
                </div>

                <div class="subtitle">
                    Invoice Penyewaan Kendaraan
                </div>
            </td>

            <td width="30%" align="right">
                <strong>No Invoice</strong><br>
                INV-{{ str_pad($pinjaman->id,5,'0',STR_PAD_LEFT) }}<br><br>

                <strong>Tanggal Cetak</strong><br>
                {{ now()->format('d-m-Y') }}
            </td>
        </tr>
    </table>

</div>

<div class="section">

    <div class="section-title">
        Data Customer
    </div>

    <table>

        <tr>
            <th width="30%">NIK</th>
            <td>{{ $pinjaman->customer->nik }}</td>
        </tr>

        <tr>
            <th>Nama Customer</th>
            <td>{{ $pinjaman->customer->nama }}</td>
        </tr>

        <tr>
            <th>No. HP</th>
            <td>{{ $pinjaman->customer->no_hp }}</td>
        </tr>

        <tr>
            <th>Alamat</th>
            <td>{{ $pinjaman->customer->alamat }}</td>
        </tr>

    </table>

</div>

<div class="section">

    <div class="section-title">
        Data Kendaraan
    </div>

    <table>

        <tr>
            <th width="30%">Nama Kendaraan</th>
            <td>{{ $pinjaman->kendaraan->nama_kendaraan }}</td>
        </tr>

        <tr>
            <th>Merk</th>
            <td>{{ $pinjaman->kendaraan->merk }}</td>
        </tr>

        <tr>
            <th>Tahun</th>
            <td>{{ $pinjaman->kendaraan->tahun }}</td>
        </tr>

    </table>

</div>

<div class="section">

    <div class="section-title">
        Data Pinjaman
    </div>

    <table>

        <tr>
            <th width="30%">Tanggal Pinjam</th>
            <td>{{ \Carbon\Carbon::parse($pinjaman->tanggal_pinjam)->format('d-m-Y') }}</td>
        </tr>

        <tr>
            <th>Tanggal Kembali</th>
            <td>{{ \Carbon\Carbon::parse($pinjaman->tanggal_kembali)->format('d-m-Y') }}</td>
        </tr>

        <tr>
            <th>Status Pinjaman</th>
            <td>{{ ucfirst($pinjaman->status) }}</td>
        </tr>

    </table>

</div>

<div class="footer">

    <div class="signature">
        Peminjam

        <div class="line"></div>

        {{ $pinjaman->customer->nama }}
    </div>

    <div class="signature" style="float:right;">
        Admin Pinjaman

        <div class="line"></div>

        ______________________
    </div>

</div>

</body>
</html>

