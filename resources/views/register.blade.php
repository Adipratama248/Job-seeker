<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Register</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="/resources/css/app.css">
        @endif
    </head>
    <body class="bg-gradient-to-br from-indigo-50 to-purple-100 dark:from-gray-900 dark:to-gray-800 text-gray-800 dark:text-gray-200 flex items-center justify-center min-h-screen p-4">
        <div class="w-full max-w-md bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl transition-all duration-300 transform hover:shadow-2xl">
            <h1 class="text-3xl font-bold mb-6 text-center text-indigo-600 dark:text-indigo-400">Create Account</h1>

            <!-- Pesan Sukses (Opsional, bisa tetap ada) -->
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-300 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Pesan Error Umum (Opsional, bisa dihilangkan jika hanya ingin modal) -->
            {{-- @if ($errors->any())
                <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-300 rounded-lg">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            @if($error !== $errors->first('email')) <!-- Jangan tampilkan error email di sini jika akan ditampilkan di modal -->
                                <li class="text-sm">{{ $error }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif --}}

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300" for="name">Full Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200" placeholder="Enter your name" />
                    @error('name') <p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300" for="email">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200" placeholder="you@example.com" />
                    @error('email') <p class="mt-1 text-xs text-red-500 dark:text-red-400 hidden">{{ $message }}</p> @enderror <!-- Sembunyikan pesan error inline -->
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300" for="password">Password</label>
                    <input id="password" name="password" type="password" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200" placeholder="••••••••" />
                    @error('password') <p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300" for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200" placeholder="••••••••" />
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300" for="role">Select Role</label>
                    <select id="role" name="role" required class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 appearance-none">
                        <option value="" disabled selected>-- choose your role --</option>
                        <option value="Society" {{ old('role')=='Society' ? 'selected' : '' }}>Society Member</option>
                        <option value="HRD" {{ old('role')=='HRD' ? 'selected' : '' }}>HRD (Human Resources)</option>
                    </select>
                    @error('role') <p class="mt-1 text-xs text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl shadow-md hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-all duration-200 transform hover:-translate-y-0.5">
                        Sign Up
                    </button>
                    <p class="text-center sm:text-left text-sm text-gray-600 dark:text-gray-400 mt-2 sm:mt-0">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 dark:hover:text-indigo-300 transition-colors duration-200">
                            Log in here
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Modal untuk Error Email -->
        <div id="emailErrorModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
            <div class="bg-white dark:bg-gray-700 rounded-xl shadow-lg p-6 w-full max-w-md transform transition-transform duration-300 scale-95 opacity-0">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-semibold text-red-600 dark:text-red-400">Registration Error</h3>
                    <button onclick="closeModal()" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 text-2xl">
                        &times;
                    </button>
                </div>
                <div class="mb-4">
                    <!-- Tampilkan pesan error email di sini -->
                    @error('email')
                        <p class="text-red-500 dark:text-red-400">{{ $message }}</p> <!-- Misalnya: The email has already been taken. -->
                    @enderror
                </div>
                <div class="flex justify-end">
                    <button onclick="closeModal()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <!-- Script JavaScript untuk Modal -->
        <script>
            // Fungsi untuk menampilkan modal
            function openModal() {
                const modal = document.getElementById('emailErrorModal');
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.querySelector('div:nth-child(1)').classList.remove('scale-95', 'opacity-0');
                    modal.querySelector('div:nth-child(1)').classList.add('scale-100', 'opacity-100');
                }, 10);
            }

            // Fungsi untuk menutup modal
            function closeModal() {
                const modal = document.getElementById('emailErrorModal');
                modal.querySelector('div:nth-child(1)').classList.remove('scale-100', 'opacity-100');
                modal.querySelector('div:nth-child(1)').classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            }

            // Cek apakah ada error email saat halaman dimuat
            document.addEventListener('DOMContentLoaded', function() {
                @if ($errors->has('email'))
                    openModal();
                @endif
            });
        </script>
    </body>
</html>