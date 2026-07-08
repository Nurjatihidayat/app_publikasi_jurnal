@extends('layouts.app')

@section('title', 'Login Dosen')

@section('content')
<div class="min-h-[70vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-slate-900 tracking-tight">
            Masuk ke Dashboard Dosen
        </h2>
        <p class="mt-2 text-center text-sm text-slate-500">
            Gunakan email dosen terdaftar Anda untuk mengelola data.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 border border-slate-100 shadow-xl rounded-2xl sm:px-10">
            <form class="space-y-6" action="{{ route('login') }}" method="POST">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">
                        Alamat Email
                    </label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                               class="block w-full px-4 py-3 border @error('email') border-rose-300 focus:ring-rose-500 focus:border-rose-500 @else border-slate-200 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-xl placeholder-slate-400 focus:outline-none text-sm transition-all">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700">
                        Password
                    </label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="block w-full px-4 py-3 border @error('email') border-rose-300 focus:ring-rose-500 focus:border-rose-500 @else border-slate-200 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-xl placeholder-slate-400 focus:outline-none text-sm transition-all">
                    </div>
                </div>

                <!-- Remember Me & Reset Password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300 rounded">
                        <label for="remember" class="ml-2 block text-sm font-medium text-slate-600">
                            Ingat Saya
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" 
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-150">
                        Masuk Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-6 text-center">
                <p class="text-xs text-slate-400">
                    Gunakan kredensial akun seeder berikut untuk pengetesan:<br>
                    <span class="font-mono text-slate-600">ahmad@univ.ac.id</span> / <span class="font-mono text-slate-600">password</span>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
