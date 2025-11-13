@extends('layouts.app')
@section('title', $course['fullname'] ?? 'Course Detail')

@section('content')
<div class="max-w-5xl mx-auto px-6 md:px-8 py-8">

  {{-- Banner / Thumbnail --}}
  @php
    $bannerRel = 'assets/images/banner.png';
    $hasBanner = \Illuminate\Support\Facades\Storage::disk('public')->exists($bannerRel);
    $bannerUrl = $hasBanner ? asset('storage/'.$bannerRel) : null;
  @endphp

  <div class="relative rounded-2xl overflow-hidden shadow">
    @if ($bannerUrl)
      <img
        src="{{ $bannerUrl }}"
        alt="Banner {{ $course['fullname'] ?? '' }}"
        class="w-full h-[280px] object-cover"
        loading="lazy"
      >
    @else
      <div class="h-[280px] bg-gray-200"></div>
    @endif

    {{-- overlay --}}
    <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-black/10 to-black/60"></div>

    {{-- Judul --}}
    <div class="absolute left-6 right-6 bottom-5 text-white">
      <div class="text-xs uppercase tracking-widest opacity-90">Course</div>
      <div class="text-2xl md:text-3xl font-extrabold leading-tight">
        {{ strtoupper($course['fullname'] ?? 'COURSE') }}
      </div>
      @if(!empty($course['teacherfullname']))
        <div class="mt-1 text-sm opacity-85">{{ $course['teacherfullname'] }}</div>
      @endif
    </div>
  </div>


  {{-- Tombol Navigasi --}}
  <div class="mt-6 bg-white rounded-2xl shadow p-4 md:p-6">
    <div class="flex gap-3 md:gap-4">
      <a href="{{ route('courses.index') }}"
         aria-current="page"
         class="flex items-center gap-3 px-5 py-3 rounded-xl border border-gray-200 shadow-sm
                bg-gray-200 text-gray-900 hover:bg-gray-200 transition">
        <i class="fas fa-book text-gray-800 text-lg"></i>
        <span class="font-medium">Courses</span>
      </a>

      <a href="{{ route('courses.statistics', $course['id']) }}"
         class="flex items-center gap-3 bg-gray-50 shadow-sm px-5 py-3 rounded-xl border border-gray-200 hover:shadow-md hover:bg-gray-100 transition">
        <i class="fas fa-chart-line text-gray-700 text-lg"></i>
        <span class="font-medium text-gray-800">Statistic</span>
      </a>
    </div>
  </div>


  {{-- Daftar Section --}}
  <div class="mt-6 space-y-4">
    @forelse(($sections ?? []) as $sec)
      @php
        $secNum  = isset($sec['section']) ? (int) $sec['section'] : null;
        $secName = trim((string)($sec['name'] ?? ''));
        $isGeneral = ($secNum === 0) || (strcasecmp($secName, 'General') === 0);

        $cloLabel = null;
        if (!$isGeneral) {
          if ($secNum === 1) $cloLabel = 'CLO-1';
          elseif ($secNum >= 2) $cloLabel = 'CLO-2';
          if (!$cloLabel && preg_match('/CLO\s*[- ]?\s*(\d+)/i', $secName, $m))
            $cloLabel = 'CLO-'.((int)$m[1]);
        }

        $collapseId = 'sec-'.md5(($secName !== '' ? $secName : 'section').'-'.($secNum ?? 'x'));
      @endphp

      <div class="bg-white rounded-2xl shadow">
        {{-- Header --}}
        <div class="flex items-center justify-between px-5 py-4">
          <button type="button" onclick="toggleSec('{{ $collapseId }}', this)" class="text-left">
            <div class="font-semibold text-gray-900 flex items-center gap-2">
              <span>{{ $secName !== '' ? $secName : ('Section '.$secNum) }}</span>
              @if($cloLabel)
                <span class="text-xs px-2 py-0.5 rounded-full bg-red-50 text-red-700 border border-red-200">{{ $cloLabel }}</span>
              @endif
            </div>
            @if(!empty($sec['desc']) || !empty($sec['summary']))
              <div class="text-sm text-gray-500">{{ $sec['desc'] ?? strip_tags($sec['summary']) }}</div>
            @endif
          </button>

          <div class="flex items-center gap-2">
            {{-- Tombol Chatbot --}}
            @if($cloLabel)
              <a href="{{ route('chatbot.show', ['course' => $course['id'], 'clo' => $cloLabel]) }}"
                 class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 hover:shadow-sm transition"
                 title="Buka Chatbot untuk {{ $cloLabel }}">
                <span class="text-lg">🤖</span>
                <span class="text-sm font-medium text-gray-700">Chatbot</span>
              </a>
            @endif

            {{-- Chevron --}}
            <button type="button"
                    class="w-9 h-9 flex items-center justify-center rounded-full border border-gray-200 bg-gray-50 hover:bg-gray-100 transition"
                    aria-expanded="false"
                    data-toggle="{{ $collapseId }}"
                    onclick="toggleSec('{{ $collapseId }}', this)">
              <i class="fas fa-chevron-down text-gray-600"></i>
            </button>
          </div>
        </div>

        {{-- Body --}}
        <div id="{{ $collapseId }}" class="px-5 pb-4 hidden">
          <div class="space-y-3">
            @php $items = $sec['modules'] ?? ($sec['items'] ?? []); @endphp
            @forelse($items as $it)
              @php
                $name     = $it['name'] ?? '-';
                $icon     = $it['icon'] ?? '📦';
                $url      = $it['url'] ?? null;
                $filename = $it['filename'] ?? '';
                $size     = $it['size'] ?? '';
              @endphp
              <div class="flex items-center justify-between gap-4 bg-white border border-gray-200 rounded-xl px-4 py-3">
                <div class="flex items-center gap-3 min-w-0">
                  <div class="text-xl">{{ $icon }}</div>
                  <div class="min-w-0">
                    <div class="text-sm font-medium text-gray-900 truncate">{{ $name }}</div>
                    <div class="text-xs text-gray-500 truncate">
                      {{ $filename }} @if($filename && $size) • @endif {{ $size }}
                    </div>
                  </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                  @if($url)
                    <a href="{{ $url }}" target="_blank"
                       class="px-3 py-2 text-sm rounded-lg bg-[#B8352E] text-white hover:brightness-110 transition">
                      Buka
                    </a>
                  @endif
                  @if(!empty($it['done']))
                    <span class="inline-flex items-center text-xs text-green-700 bg-green-50 border border-green-200 px-2 py-1 rounded">
                      <i class="fas fa-check mr-1"></i>Selesai
                    </span>
                  @endif
                </div>
              </div>
            @empty
              <div class="text-sm text-gray-500">Belum ada materi pada bagian ini.</div>
            @endforelse
          </div>
        </div>
      </div>
    @empty
      <div class="bg-white rounded-2xl shadow p-6 text-sm text-gray-600">
        Tidak ada section untuk kursus ini.
      </div>
    @endforelse
  </div>


  {{-- FAB Chatbot --}}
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
  function toggleSec(id, btn) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.toggle('hidden');
    if (btn) {
      const icon = btn.querySelector('i');
      const expanded = el.classList.contains('hidden') ? 'false' : 'true';
      btn.setAttribute('aria-expanded', expanded);
      if (icon) {
        icon.classList.toggle('fa-chevron-down', expanded === 'false');
        icon.classList.toggle('fa-chevron-up', expanded === 'true');
      }
    }
  }
</script>
@endpush
