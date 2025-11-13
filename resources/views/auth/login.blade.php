@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<div class="max-w-7xl mx-auto px-6 md:px-12 py-12 md:py-16">
  <div class="grid md:grid-cols-2 gap-12 items-center">

    {{-- Gambar kiri --}}
    <div class="hidden md:flex justify-center">
      <img src="{{ asset('storage/assets/images/icon.png') }}" alt="Mascot"
           class="w-full max-w-[420px] h-auto select-none drop-shadow-lg">
    </div>

    {{-- Form login --}}
    <div class="w-full max-w-md mx-auto bg-white rounded-3xl shadow-2xl ring-1 ring-gray-100 p-10">
      <h1 class="text-[22px] font-semibold text-[#B8352E] mb-1">Login</h1>
      <p class="text-gray-600 mb-6">Sign in to your account to access Chatbot</p>

      @if (session('status'))
        <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 rounded-md px-3 py-2">
          {{ session('status') }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
        @csrf
        <div>
          <label class="block text-sm text-gray-700 mb-1">Email address</label>
          <input type="email" name="email" value="{{ old('email') }}" required
                 class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#B8352E] transition"
                 placeholder="you@example.com">
          @error('email')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-700 mb-1">Password</label>
          <input type="password" name="password" required
                 class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#B8352E] transition"
                 placeholder="••••••••">
          @error('password')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex items-center justify-between text-sm">
          <label class="inline-flex items-center gap-2 text-gray-600">
            <input type="checkbox" name="remember" class="rounded border-gray-300">
            Remember me
          </label>
        </div>

        <button type="submit"
                class="block w-full bg-[#B8352E] hover:bg-[#a52e28] text-white py-2.5 rounded-lg font-medium transition">
          Login
        </button>
      </form>

      <div class="text-center text-sm mt-6 space-y-2">
        <a href="{{ route('password.request') }}" class="text-[#B8352E] hover:underline">Forgot password?</a>
        <div>
          <span class="text-gray-600">Don’t have an account?</span>
          <a href="{{ route('register') }}" class="text-[#B8352E] hover:underline">Sign Up</a>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
