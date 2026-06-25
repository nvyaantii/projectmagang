
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TelkomAkses - Sistem Laporan Gangguan</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            background:#fafafa;
        }

        a{
            text-decoration:none;
        }

        .navbar{
            height:80px;
            background:#fff;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0 70px;
            border-bottom:1px solid #e5e5e5;
        }

        .logo{
            font-size:26px;
            font-weight:700;
            color:#d32f2f;
        }

        .menu{
            display:flex;
            gap:40px;
            align-items:center;
        }

        .menu a{
            color:#444;
            font-size:16px;
            font-weight:500;
            transition:.3s;
        }

        .menu a:hover{
            color:#d32f2f;
        }

        .auth{
            display:flex;
            align-items:center;
        }

        .btn-login{
            background:#d32f2f;
            color:white;
            padding:10px 22px;
            border-radius:6px;
            font-weight:600;
            margin-right:10px;
        }

        .btn-register{
            border:1px solid #d32f2f;
            color:#d32f2f;
            padding:10px 22px;
            border-radius:6px;
            font-weight:600;
        }

        .btn-register:hover{
            background:rgba(211,47,47,.05);
        }

        /* DROPDOWN USER */

        .dropdown{
            position:relative;
            display:inline-block;
        }

        .dropbtn{
            background:none;
            border:none;
            cursor:pointer;
            font-size:15px;
            font-weight:600;
            color:#333;
            padding:10px;
        }

        .dropdown-content{
            display:none;
            position:absolute;
            right:0;
            top:45px;
            background:white;
            min-width:220px;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,.15);
            z-index:999;
        }

        .dropdown-content a{
            display:block;
            padding:12px 15px;
            color:#333;
        }

        .dropdown-content a:hover{
            background:#f5f5f5;
        }

        .logout-btn{
            width:100%;
            border:none;
            background:white;
            text-align:left;
            padding:12px 15px;
            cursor:pointer;
            font-size:14px;
        }

        .logout-btn:hover{
            background:#f5f5f5;
        }

        .dropdown:hover .dropdown-content{
            display:block;
        }

        /* HERO */

        .hero{
            min-height:85vh;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:60px;
            padding:0 70px;
        }

        .hero-left{
            flex:1;
        }

        .hero-left h1{
            font-size:48px;
            line-height:1.25;
            color:#d32f2f;
            margin-bottom:20px;
        }

        .hero-left p{
            color:#555;
            font-size:16px;
            line-height:1.7;
            max-width:550px;
            margin-bottom:35px;
        }

        .btn-main{
            display:inline-block;
            background:#d32f2f;
            color:white;
            padding:14px 32px;
            border-radius:8px;
            font-size:16px;
            font-weight:600;
            box-shadow:0 4px 12px rgba(211,47,47,.2);
        }

        .hero-right{
            flex:1;
            text-align:center;
        }

        .hero-right img{
            width:100%;
            max-width:600px;
            border-radius:15px;
            box-shadow:0 15px 35px rgba(0,0,0,.12);
        }

        .fitur{
            padding:80px 70px;
            background:white;
        }

        .fitur-title{
            text-align:center;
            color:#d32f2f;
            font-size:32px;
            margin-bottom:50px;
        }

        .fitur-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;
        }

        .card{
            background:white;
            border-radius:15px;
            padding:30px;
            box-shadow:0 5px 15px rgba(0,0,0,.05);
            border:1px solid #f0f0f0;
        }

        .card h3{
            color:#d32f2f;
            margin-bottom:15px;
        }

        .card p{
            color:#666;
            line-height:1.6;
        }

        footer{
            background:#d32f2f;
            color:white;
            text-align:center;
            padding:25px;
        }

        @media(max-width:900px){
            .navbar{
                padding:20px;
            }

            .menu{
                display:none;
            }

            .hero{
                flex-direction:column-reverse;
                text-align:center;
                padding:50px 20px;
            }

            .fitur{
                padding:60px 20px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">
        TelkomAkses
    </div>

    <div class="menu">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('lapor') }}">Lapor</a>
    </div>

    <div class="auth">

        @auth

        <div class="dropdown">

            <button class="dropbtn">
                👋 Halo, {{ Auth::user()->name }}
            </button>

            <div class="dropdown-content">

                <a href="{{ route('histori.laporan') }}">
                    📋 Histori Laporan
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="logout-btn">
                        🚪 Logout
                    </button>
                </form>

            </div>

        </div>

        @else

            <a href="{{ url('/login') }}" class="btn-login">
                Sign In
            </a>

            <a href="{{ url('/register') }}" class="btn-register">
                Sign Up
            </a>

        @endauth

    </div>
</nav>

<section class="hero">
    <div class="hero-left">
        <h1>
            Laporkan Gangguan<br>Jaringan Dengan Cepat
        </h1>

        <p>
            Sistem pelaporan gangguan jaringan untuk pengawas lapangan
            TelkomAkses. Lokasi akan terdeteksi otomatis sehingga proses
            pelaporan menjadi lebih cepat, akurat, dan efisien.
        </p>

        <a href="{{ route('lapor') }}" class="btn-main">
            Mulai Lapor
        </a>
    </div>

    <div class="hero-right">
        <img src="{{ asset('images/home project magang.jpg') }}" alt="TelkomAkses">
    </div>
</section>

<section class="fitur">
    <h2 class="fitur-title">Fitur Utama</h2>

    <div class="fitur-grid">

        <div class="card">
            <h3>📍 Lokasi Otomatis</h3>
            <p>Sistem mendeteksi lokasi pelapor secara otomatis seperti share location.</p>
        </div>

        <div class="card">
            <h3>📷 Upload Foto</h3>
            <p>Dokumentasikan kondisi gangguan dengan foto langsung dari lapangan.</p>
        </div>

        <div class="card">
            <h3>📊 Monitoring Laporan</h3>
            <p>Pantau status laporan yang telah dikirim secara realtime.</p>
        </div>

    </div>
</section>

<footer>
    © {{ date('Y') }} TelkomAkses - Sistem Pelaporan Gangguan Jaringan
</footer>

</body>
</html>
```
