@extends('layouts.app')
@section('title','Courses')

@section('content')
<div class="max-w-7xl mx-auto px-6 md:px-12">

  {{-- Greeting --}}
  <div class="flex items-center gap-6 mb-4">
    <div class="w-40 h-40 shrink-0 relative z-20">
      <img src="{{ asset('storage/assets/images/emoji_transparent.png') }}" 
           alt="Mascot" 
           class="w-full h-full object-contain select-none">
    </div>

    <div class="leading-tight translate-y-[2px]">
      <h1 class="font-semibold text-xl text-gray-900">
        Halo, {{ auth()->user()->name ?? 'User' }}
      </h1>
      <p class="text-base text-gray-600 mt-1">
        Yuk, lanjut belajar! Pilih mata kuliah yang ingin kamu akses hari ini.
      </p>
    </div>
  </div>

  {{-- Course Grid --}}
  <div class="relative z-10 bg-white rounded-2xl shadow-md border border-gray-100 px-8 md:px-10 py-10">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
      @forelse(($courses ?? []) as $c)
        @continue(($c['id'] ?? 1) == 1)
        <a href="{{ route('courses.show', $c['id']) }}"
           class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-lg hover:-translate-y-1 transition transform duration-200">
          {{-- Thumbnail --}}
          <div class="h-32 bg-gray-200 rounded-lg mb-3"></div>

          {{-- Info --}}
          <div class="space-y-2">
            <h3 class="text-sm font-medium text-gray-900 leading-tight line-clamp-2">
              {{ $c['fullname'] ?? $c['shortname'] ?? 'Course' }}
            </h3>
            <p class="text-xs text-gray-500">{{ $c['shortname'] ?? '' }}</p>

            {{-- Progress --}}
            @php $pct = (int)($c['progress'] ?? 0); @endphp
            <div class="pt-2">
              <div class="h-1.5 w-full bg-gray-200 rounded-full overflow-hidden">
                <div class="h-1.5 bg-[#B8352E] rounded-full transition-all duration-300" style="width: {{ $pct }}%"></div>
              </div>
              <div class="text-right text-xs text-gray-500 mt-1">{{ $pct }}%</div>
            </div>
          </div>
        </a>
      @empty
        <div class="col-span-full text-center text-sm text-gray-600 py-6">
          Belum ada mata kuliah yang terdaftar.
        </div>
      @endforelse
    </div>
  </div>

  {{-- Floating Chatbot Button --}}
  <button type="button" onclick="window.__openChatbotFromFab?.()"
          class="fixed right-8 bottom-8 w-16 h-16 rounded-full bg-white shadow-xl flex items-center justify-center hover:shadow-2xl transition">
    <svg class="animate-bounce" width="34" height="34" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <path d="M4 12a8 8 0 1 1 15.3 3.4L20 21l-5.6-1.3A8 8 0 0 1 4 12z"
            stroke="#B8352E" stroke-width="1.6" stroke-linejoin="round"/>
      <circle cx="9" cy="12" r="1" fill="#B8352E"/>
      <circle cx="15" cy="12" r="1" fill="#B8352E"/>
      <path d="M9 15c1.2.8 4 .8 6 0" stroke="#B8352E" stroke-width="1.6" stroke-linecap="round"/>
    </svg>
  </button>
</div>
@endsection

@push('scripts')
<script>
  // Share daftar mata kuliah ke layout agar bisa diakses chatbot modal
  window.__COURSES__ = @json($courses ?? []);
</script>
@endpush