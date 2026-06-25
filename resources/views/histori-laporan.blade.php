<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Laporan</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            background:#f4f6f9;
        }

        /* NAVBAR */
        .navbar{
            background:#e60000;
            padding:15px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .navbar h2{
            color:white;
        }

        .navbar a{
            color:white;
            text-decoration:none;
            margin-left:20px;
            font-weight:500;
        }

        /* CONTAINER */
        .container{
            width:95%;
            margin:30px auto;
        }

        /* CARD TOTAL */
        .card-total{
            background:white;
            border-radius:12px;
            padding:18px 25px;
            margin-bottom:25px;
            box-shadow:0 2px 10px rgba(0,0,0,.08);

            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .card-total h2{
            font-size:16px;
            color:#666;
            margin:0;
        }

        .card-total h1{
            font-size:35px;
            color:#e60000;
            margin:0;
        }

        /* TABLE */
        .table-box{
            background:white;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        thead{
            background:#e60000;
            color:white;
        }

        th{
            padding:15px;
            text-align:left;
            font-size:14px;
        }

        td{
            padding:12px 15px;
            border-bottom:1px solid #eee;
            font-size:14px;
            vertical-align:middle;
        }

        tbody tr:hover{
            background:#fafafa;
        }

        /* CONTAINER FOTO MULTIPLE */
        .foto-container {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        /* FOTO */
        .foto{
            width:45px;
            height:45px;
            border-radius:8px;
            object-fit:cover;
            border:2px solid #ddd;
            transition: transform 0.2s;
        }

        .foto:hover {
            transform: scale(1.1);
        }

        /* STATUS BADGES */
        .badge{
            padding:6px 12px;
            border-radius:20px;
            color:white;
            font-size:12px;
            font-weight:bold;
        }

        .proses{
            background:#f39c12;
        }

        .done{
            background:#27ae60;
        }

        .selesai{
            background:#27ae60;
        }

        /* ✨ Tambah styling warna badge untuk status dihentikan */
        .dihentikan{
            background:#8a0000; /* Warna merah tua gelap agar senada dengan TelkomAkses */
        }

        .empty{
            padding:50px;
            text-align:center;
            color:#777;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>TelkomAkses</h2>
        <div>
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ route('lapor') }}">Lapor</a>
            <a href="{{ route('histori.laporan') }}">Histori</a>
        </div>
    </div>

    <div class="container">
        <div class="card-total">
            <div>
                <h2>Total Laporan Saya</h2>
            </div>
            <h1>{{ $laporans->count() }}</h1>
        </div>

        <div class="table-box">
            @if($laporans->count())
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporans as $laporan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($laporan->foto)
                                @php
                                    $fotos = json_decode($laporan->foto, true);
                                @endphp

                                @if(is_array($fotos) && count($fotos) > 0)
                                    <div class="foto-container">
                                        @foreach($fotos as $foto)
                                            <a href="{{ asset('storage/' . $foto) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $foto) }}" class="foto" alt="Foto Gangguan">
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    -
                                @endif
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $laporan->nama }}</td>
                        <td>{{ $laporan->deskripsi }}</td>
                        <td>
                            <span class="badge {{ strtolower($laporan->status) }}">
                                {{ strtoupper($laporan->status) }}
                            </span>
                        </td>
                        <td>
                            {{ $laporan->created_at->format('d M Y H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <div class="empty">
                    <h3>Belum Ada Laporan</h3>
                </div>
            @endif
        </div>
    </div>

</body>
</html>