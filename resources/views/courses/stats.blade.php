@extends('layouts.app')
@section('title', 'Statistic')

@section('content')
@php
  // Ambil ID course baik dari array maupun object
  $cid = (int) (is_array($course) ? ($course['id'] ?? 0) : ($course->id ?? 0));
  $cname = is_array($course)
    ? ($course['fullname'] ?? 'COURSE')
    : ($course->fullname ?? 'COURSE');
@endphp

<div class="max-w-7xl mx-auto px-6 md:px-10 py-8">
  {{-- Judul --}}
  <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 mb-5">
    {{ strtoupper($cname) }}
  </h1>

  {{-- CARD: Tombol navigasi --}}
  <div class="bg-white rounded-2xl shadow p-4 md:p-6 mb-6">
    <div class="flex gap-3 md:gap-4">
      {{-- Tombol Courses --}}
      <a href="{{ $cid ? route('courses.show', $cid) : route('courses.index') }}"
         class="flex items-center gap-3 bg-gray-50 shadow-sm px-5 py-3 rounded-xl border border-gray-200 hover:shadow-md hover:bg-gray-100 transition">
        <i class="fas fa-book text-gray-700 text-lg"></i>
        <span class="font-medium text-gray-800">Courses</span>
      </a>

      {{-- Tombol Statistic (aktif) --}}
      <a href="{{ $cid ? route('courses.statistics', $cid) : '#' }}"
         aria-current="page"
         class="flex items-center gap-3 px-5 py-3 rounded-xl border border-gray-200 shadow-sm
                bg-gray-200 text-gray-900 pointer-events-none">
        <i class="fas fa-chart-line text-gray-800 text-lg"></i>
        <span class="font-medium">Statistic</span>
      </a>
    </div>
  </div>

  {{-- Grafik Durasi Interaksi Chatbot --}}
  <div class="bg-white shadow rounded-2xl p-6">
    <h3 class="text-lg font-semibold mb-4 text-gray-800">
      Interaction Duration with Chatbot
    </h3>
    <div class="h-96">
      <canvas id="courseChart"></canvas>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const ctx = document.getElementById('courseChart').getContext('2d');

  new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['M1','M2','M3','M4','M5','M6','M7','M8','M9','M10','M11','M12','M13','M14','M15'],
      datasets: [
        {
          label: 'My Activity',
          data: [2,5,2,6,1,2,3,7,6,5,4,2,1,0,6],
          borderColor: '#28a745',
          backgroundColor: '#28a745',
          fill: false,
          tension: 0.3,
          pointRadius: 3
        },
        {
          label: 'Class Average',
          data: [1,3,10,4,2,8,9,2,7,8,5,8,2,1,2],
          borderColor: '#dc3545',
          backgroundColor: '#dc3545',
          fill: false,
          tension: 0.3,
          pointRadius: 3
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { position: 'top' } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
  });
});
</script>
@endpush
