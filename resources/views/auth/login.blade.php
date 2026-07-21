<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Customer - Rental Kendaraan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">
        
        <!-- Header -->
        <div class="bg-blue-600 p-6 text-center text-white">
            <h1 class="text-2xl font-bold">Login</h1>
            <p class="text-blue-100 text-sm mt-1">Masuk untuk melanjutkan peminjaman</p>
        </div>

        <!-- Form Login -->
        <form action="{{ route('login.submit') }}" method="POST" class="p-6 md:p-8 space-y-4">
            @csrf

            @if($errors->any())
                <div class="p-3 text-sm text-red-800 bg-red-50 rounded-lg border border-red-200">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Input Email / NIK -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input 
                    type="text" 
                    name="email" 
                    id="email" 
                    value="{{ old('email') }}"
                    class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition" 
                    placeholder="Masukkan Email" 
                    required 
                    autofocus>
            </div>

            <!-- Input Password -->
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                </div>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition" 
                    placeholder="••••••••" 
                    required>
            </div>

            <!-- Tombol Submit -->
            <button 
                type="submit" 
                class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm transition">
                Masuk
            </button>

            <!-- Link Register -->
            <p class="text-center text-sm text-gray-600 mt-4">
                Belum terdaftar? 
                <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Daftar Akun Baru</a>
            </p>
        </form>

    </div>

</body>
</html>