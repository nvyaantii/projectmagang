<x-guest-layout>

    <h2 style="text-align:center; color:#e60000; font-size:24px; font-weight:bold; margin-bottom:20px;">
        TelkomAkses 
    </h2>

    <!-- ✅ PESAN SUKSES REGISTER -->
    @if(session('success'))
        <div style="
            background:#d4edda;
            color:#155724;
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
            text-align:center;
        ">
            {{ session('success') }}
        </div>
    @endif

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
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

        <!-- Remember -->
        <div style="margin-top:10px;">
            <input type="checkbox" name="remember"> Remember me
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
                Login
            </button>
        </div>

    </form>

</x-guest-layout>