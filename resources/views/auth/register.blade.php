<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Customer - Rental Kendaraan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl overflow-hidden my-6">
        
        <!-- Header -->
        <div class="bg-blue-600 p-6 text-center text-white">
            <h1 class="text-2xl font-bold">Pendaftaran</h1>
            <p class="text-blue-100 text-sm mt-1">Lengkapi data diri Anda untuk membuat akun</p>
        </div>

        <!-- Form Register -->
        <form action="{{ route('register.submit') }}" method="POST" class="p-6 md:p-8 space-y-4">
            @csrf

            <!-- Alert Error Validasi -->
            @if($errors->any())
                <div class="p-3 text-sm text-red-800 bg-red-50 rounded-lg border border-red-200">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- NIK -->
                <div>
                    <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK (KTP)</label>
                    <input 
                        type="text" 
                        name="nik" 
                        id="nik" 
                        maxlength="16"
                        value="{{ old('nik') }}"
                        class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition" 
                        placeholder="16 digit NIK" 
                        required>
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input 
                        type="text" 
                        name="nama" 
                        id="nama" 
                        value="{{ old('nama') }}"
                        class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition" 
                        placeholder="Nama sesuai KTP" 
                        required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        value="{{ old('email') }}"
                        class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition" 
                        placeholder="nama@email.com" 
                        required>
                </div>

                <!-- No HP -->
                <div>
                    <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-1">No. Handphone / WA</label>
                    <input 
                        type="text" 
                        name="no_hp" 
                        id="no_hp" 
                        value="{{ old('no_hp') }}"
                        class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition" 
                        placeholder="081234567890" 
                        required>
                </div>
            </div>

            <!-- Alamat -->
            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                <textarea 
                    name="alamat" 
                    id="alamat" 
                    rows="2"
                    class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition" 
                    placeholder="Masukkan alamat domisili saat ini" 
                    required>{{ old('alamat') }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-4">
                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition" 
                        placeholder="Min. 6 karakter" 
                        required>
                </div>
            </div>

            <!-- Tombol Submit -->
            <button 
                type="submit" 
                class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm transition mt-2">
                Daftar Akun
            </button>

            <!-- Link Login -->
            <p class="text-center text-sm text-gray-600 mt-4">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Masuk di sini</a>
            </p>
        </form>

    </div>

</body>
</html>