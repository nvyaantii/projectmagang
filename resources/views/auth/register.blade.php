<x-guest-layout>

    <h2 style="text-align:center; color:#e60000; font-size:24px; font-weight:bold; margin-bottom:20px;">
        Registrasi 
    </h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nama -->
        <div>
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                style="width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc;">
            
            @error('name')
                <div style="color:red; font-size:12px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div style="margin-top:15px;">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                style="width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc;">
            
            @error('email')
                <div style="color:red; font-size:12px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div style="margin-top:15px;">
            <label>Password</label>
            <input type="password" name="password" required
                style="width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc;">
            
            @error('password')
                <div style="color:red; font-size:12px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div style="margin-top:15px;">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                style="width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc;">
        </div>

        <!-- Button -->
        <div style="margin-top:20px;">
            <button type="submit" style="
                width:100%;
                background:#e60000;
                color:white;
                padding:12px;
                border:none;
                border-radius:6px;
                font-weight:bold;
                cursor:pointer;
            ">
                Daftar
            </button>
        </div>

        <!-- Link ke Login -->
        <div style="text-align:center; margin-top:15px;">
            <a href="/login" style="color:#e60000;">
                Sudah punya akun? Login
            </a>
        </div>

    </form>

</x-guest-layout>