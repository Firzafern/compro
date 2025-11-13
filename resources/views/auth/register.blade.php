@extends('layouts.guest')
@section('title', 'Sign Up')

@section('content')
  <div class="max-w-7xl mx-auto px-6 md:px-12 py-10 md:py-14">
    <div class="grid md:grid-cols-2 gap-10 items-start">

      {{-- Kolom kiri: maskot --}}
      <div class="hidden md:block">
        <img src="{{ asset('storage/assets/images/icon.png') }}" alt="Mascot"
             class="w-full max-w-[520px] h-auto select-none">
      </div>

      {{-- Kolom kanan: form --}}
      <div class="w-full md:pl-8">
        <div class="bg-white rounded-2xl shadow-xl ring-1 ring-gray-100 p-6 md:p-8 max-w-lg ml-auto">
          <h1 class="text-[22px] font-semibold text-[#B8352E]">Sign Up</h1>
          <p class="text-gray-600 mt-1 mb-5">Create your account to access Chatbot</p>

          <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <div>
              <label class="block text-sm text-gray-700 mb-1">Full Name</label>
              <input name="name" type="text" required value="{{ old('name') }}"
                     class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#B8352E] transition">
              @error('name')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="block text-sm text-gray-700 mb-1">Email Address</label>
              <input name="email" type="email" required value="{{ old('email') }}"
                     class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#B8352E] transition">
              @error('email')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm text-gray-700 mb-1">Password</label>
                <input name="password" type="password" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#B8352E] transition">
                @error('password')
                  <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700 mb-1">Confirm Password</label>
                <input name="password_confirmation" type="password" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#B8352E] transition">
              </div>
            </div>

            <div class="pt-2">
              <button type="submit"
                      class="w-[130px] bg-[#B8352E] hover:bg-red-700 text-white py-2 rounded-lg transition">
                Sign Up
              </button>
            </div>
          </form>

          <div class="text-right text-sm mt-6">
            <span class="text-gray-600">Already have an account?</span>
            <a href="{{ route('login') }}" class="text-[#B8352E] hover:underline font-medium">Login</a>
          </div>
        </div>
      </div>

    </div>
  </div>
@endsection


{{-- Footer --}}
@section('footer')
  <footer class="bg-[#0B1220] text-slate-200 pt-10">
    <div class="max-w-7xl mx-auto px-6 md:px-12 pb-8">
      <div class="grid md:grid-cols-4 gap-10 items-start">

        {{-- Brand + tagline --}}
        <div>
          <img src="{{ asset('storage/assets/images/icon.png') }}" alt="Brand" class="h-12 w-auto mb-4">
          <p class="text-sm text-slate-300 leading-6">
            Center of e-Learning and Open<br>Education
          </p>
        </div>

        {{-- Address --}}
        <div>
          <h3 class="font-semibold text-white mb-3">Address</h3>
          <p class="text-sm text-slate-300 leading-6">
            Gedung Panehan Pasca Sarjana Lantai 1,<br>
            Jl. Telekomunikasi Terusan Buah Batu,<br>
            Bandung – 40257, Indonesia
          </p>
          <ul class="mt-3 space-y-2 text-sm text-slate-300">
            <li><i class="fa-solid fa-envelope mr-2"></i> e-Mail: clove@telkomuniversity.ac.id</li>
            <li><i class="fa-solid fa-phone mr-2"></i> Khusus Dosen: +62 821-1666-3563</li>
            <li><i class="fa-solid fa-phone mr-2"></i> Khusus Dosen: +62 821-1666-3563</li>
          </ul>
        </div>

        {{-- Related Links --}}
        <div>
          <h3 class="font-semibold text-white mb-3">Related Links</h3>
          <div class="flex items-center gap-5">
            <img src="{{ asset('storage/assets/images/owl.png') }}" alt="Owl" class="h-14 w-auto">
            <img src="{{ asset('storage/assets/images/cae3.png') }}" alt="CAE" class="h-14 w-auto">
          </div>
        </div>

        {{-- Social Media --}}
        <div>
          <h3 class="font-semibold text-white mb-3">Social Media</h3>
          <div class="flex items-center gap-5 text-xl text-slate-300">
            <i class="fa-brands fa-facebook-f hover:text-white cursor-pointer"></i>
            <i class="fa-brands fa-x-twitter hover:text-white cursor-pointer"></i>
            <i class="fa-brands fa-linkedin-in hover:text-white cursor-pointer"></i>
            <i class="fa-brands fa-google-plus-g hover:text-white cursor-pointer"></i>
            <i class="fa-brands fa-youtube hover:text-white cursor-pointer"></i>
            <i class="fa-brands fa-instagram hover:text-white cursor-pointer"></i>
          </div>
        </div>
      </div>
    </div>

    {{-- Bottom bar --}}
    <div class="border-t border-slate-700">
      <div class="max-w-7xl mx-auto px-6 md:px-12 py-4 flex items-center gap-6 text-sm text-slate-400">
        <a href="#" class="hover:text-slate-200">Privacy Policy</a>
        <a href="#" class="hover:text-slate-200">Terms &amp; Conditions</a>
      </div>
    </div>
  </footer>
@endsection
