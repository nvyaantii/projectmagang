<h2>Form Laporan Gangguan</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>+
@endif

<form action="/lapor" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="nama" placeholder="Nama"><br><br>

    <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br><br>

    <input type="file" name="foto"><br><br>

    <input type="text" name="latitude" placeholder="Latitude"><br>
    <input type="text" name="longitude" placeholder="Longitude"><br><br>

    <button type="submit">Kirim</button>
</form>