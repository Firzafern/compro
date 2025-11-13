@extends('layouts.guest')
@section('title', 'Reset Password')

@section('content')
<div class="min-h-screen flex flex-col justify-between bg-[#F6F9FC]">

  {{-- Konten Utama --}}
  <div class="max-w-7xl mx-auto px-6 md:px-12 py-10 md:py-14">
    <div class="grid md:grid-cols-2 gap-10 items-center">

      {{-- Ilustrasi --}}
      <div class="hidden md:flex justify-center">
        <img src="{{ asset('storage/assets/images/icon.png') }}" 
             alt="Mascot Illustration"
             class="w-full max-w-[480px] h-auto select-none">
      </div>

      {{-- Form --}}
      <div class="w-full md:pl-8 flex justify-center md:justify-start">
        <div class="bg-white rounded-2xl shadow-lg ring-1 ring-gray-100 p-8 w-full max-w-md">
          
          {{-- Heading --}}
          <h1 class="text-[22px] font-semibold text-[#B8352E]">Reset Password</h1>
          <p class="text-gray-600 mt-1 mb-6">
            Enter your registered email address and we’ll send you a link to reset your password.
          </p>

          {{-- Alert --}}
          @if (session('status'))
            <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 rounded-md px-3 py-2">
              {{ session('status') }}
            </div>
          @endif

          {{-- Form --}}
          <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf
            <div>
              <label class="block text-sm text-gray-700 mb-1">Email address</label>
              <input type="email" name="email" value="{{ old('email') }}" required
                     class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#B8352E]">
              @error('email') 
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p> 
              @enderror
            </div>

            {{-- Tombol Kirim --}}
            <button type="submit"
                    class="w-full bg-[#B8352E] hover:bg-red-700 text-white py-2.5 rounded-lg font-medium transition">
              Send Reset Link
            </button>
          </form>

          {{-- Link ke Login --}}
          <div class="text-center text-sm mt-6">
            <span class="text-gray-600">Remembered your password?</span>
            <a href="{{ route('login') }}" class="text-[#B8352E] hover:underline font-medium">Login</a>
          </div>
        </div>
      </div>

    </div>
  </div>

  {{-- Footer --}}
  @include('layouts.footer')

</div>
@endsection