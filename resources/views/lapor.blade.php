<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Gangguan</title>

    <style>
        body{
            margin:0;
            font-family:'Segoe UI',sans-serif;
            background:#f4f6f9;
        }

        .navbar{
            background:#e60000;
            padding:15px 30px;
            color:white;
            font-size:18px;
            font-weight:bold;
        }

        .wrapper{
            display:flex;
            padding:40px;
            gap:30px;
        }

        .form-box{
            flex:1.5;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        }

        .form-box h2{
            margin-bottom:20px;
            color:#333;
        }

        input,
        textarea{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border-radius:6px;
            border:1px solid #ccc;
            font-size:14px;
        }

        textarea{
            resize:none;
        }

        button{
            width:100%;
            padding:12px;
            background:#e60000;
            color:white;
            border:none;
            border-radius:6px;
            font-weight:bold;
            cursor:pointer;
            font-size:15px;
        }

        button:hover{
            background:#b30000;
        }

        .btn-lokasi{
            background:#990000;
            margin-bottom:15px;
        }

        .btn-lokasi:hover{
            background:#730000;
        }

        .info{
            flex:1;
        }

        .info h1{
            color:#e60000;
            font-size:32px;
            margin-bottom:15px;
        }

        .info p{
            color:#555;
            line-height:1.7;
        }

        .success-container{
            max-width:550px;
            margin:60px auto;
            background:white;
            padding:40px;
            border-radius:12px;
            text-align:center;
            box-shadow:0 5px 25px rgba(0,0,0,.1);
        }

        .success-icon{
            font-size:60px;
            margin-bottom:20px;
        }

        .btn-back{
            display:inline-block;
            background:#e60000;
            color:white;
            text-decoration:none;
            padding:12px 25px;
            border-radius:6px;
            font-weight:bold;
        }

        @media(max-width:768px){
            .wrapper{
                flex-direction:column;
                padding:20px;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    TelkomAkses - Sistem Pelaporan Gangguan
</div>

@if(session('success'))

<div class="success-container">

    <div class="success-icon">✅</div>

    <h2>Laporan Berhasil Dikirim</h2>

    <p>
        Terima kasih. Laporan gangguan Anda telah berhasil dikirim
        dan akan segera ditindaklanjuti oleh petugas.
    </p>

    <a href="/" class="btn-back">
        Kembali ke Beranda
    </a>

</div>

@else

<div class="wrapper">

    <div class="form-box">

        <h2>Form Laporan Gangguan</h2>

        <form id="laporForm" action="/lapor" method="POST" enctype="multipart/form-data">

            @csrf

            <label style="font-weight:bold;">
                Nama Pelapor
            </label>

            <input
                type="text"
                value="{{ Auth::user()->name }}"
                readonly
                style="background:#f5f5f5; color:#555; font-weight:600;">

            <textarea
                name="deskripsi"
                rows="4"
                placeholder="Deskripsikan gangguan yang ditemukan..."
                required></textarea>

            
<label style="font-weight:bold;">
    Upload Foto Gangguan (Bisa Lebih Dari 1 Foto)
</label>

<input
    type="file"
    name="foto[]"
    id="foto"
    multiple
    accept="image/*"
    required>

<small
    id="jumlahFoto"
    style="
        display:block;
        margin-top:-10px;
        margin-bottom:15px;
        color:#666;
    ">
    Belum ada foto dipilih
</small>
            <button
                type="button"
                class="btn-lokasi"
                onclick="getLocation()">

                📍 Ambil Lokasi Saya

            </button>

            <input
                type="text"
                name="latitude"
                placeholder="Latitude"
                readonly
                required>

            <input
                type="text"
                name="longitude"
                placeholder="Longitude"
                readonly
                required>

            <button type="submit" id="btnSubmit">
                Kirim Laporan
            </button>

        </form>

    </div>

    <div class="info">

        <h1>
            Laporan Gangguan Jaringan
        </h1>

        <p>
            Sistem ini digunakan untuk membantu pengawas lapangan
            dalam melaporkan gangguan jaringan secara cepat dan akurat.
            Lokasi pelapor akan terdeteksi secara otomatis sehingga
            mempermudah proses penanganan oleh petugas TelkomAkses.
        </p>

    </div>

</div>

@endif

<script>

function getLocation()
{
    if(navigator.geolocation)
    {
        navigator.geolocation.getCurrentPosition(function(position){

            document.querySelector('input[name="latitude"]').value =
            position.coords.latitude;

            document.querySelector('input[name="longitude"]').value =
            position.coords.longitude;

            alert("Lokasi berhasil diambil ✅");

        }, function(){

            alert("Gagal mengambil lokasi. Aktifkan GPS atau izin lokasi browser.");

        });
    }
    else
    {
        alert("Browser tidak mendukung geolocation.");
    }
}

document.getElementById('laporForm')?.addEventListener('submit', function(){

    let btn = document.getElementById('btnSubmit');

    btn.innerHTML = "Mengirim Laporan...";

    btn.disabled = true;

    btn.style.background = "#999";

});

</script>

<script>

document.getElementById('foto').addEventListener('change', function(){

    let jumlah = this.files.length;

    document.getElementById('jumlahFoto').innerHTML =
        jumlah + ' foto dipilih';

});

</script>



</body>
</html>
