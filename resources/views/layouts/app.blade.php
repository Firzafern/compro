<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title','Chatbot Platform')</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  @vite('resources/css/app.css')
  @vite('resources/js/app.js')
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  @stack('head')
</head>
<body class="bg-[#F4F8FC] font-sans text-gray-900">

  <div class="flex min-h-screen">

    {{-- ==== SIDEBAR ==== --}}
    <aside id="sidebar"
      class="w-20 bg-white shadow-lg flex flex-col items-center py-6 fixed h-full transition-all duration-500 z-40">

      {{-- Toggle --}}
      <button id="toggleSidebar" class="mb-8 text-gray-600 hover:text-[#B8352E] focus:outline-none">
        <i class="fas fa-grip-lines text-xl"></i>
      </button>

      {{-- Navigation --}}
      <nav class="flex flex-col space-y-6 text-gray-500">
        <a href="{{ route('courses.index') }}" class="hover:text-[#B8352E] flex items-center space-x-2">
          <i class="fa-solid fa-graduation-cap text-xl"></i>
          <span class="hidden sidebar-text">Courses</span>
        </a>

        <a href="{{ route('profile') }}" class="hover:text-[#B8352E] flex items-center space-x-2">
          <i class="fa-regular fa-user text-xl"></i>
          <span class="hidden sidebar-text">Profile</span>
        </a>

        <button id="chatbotMenu"
                class="hover:text-[#B8352E] flex items-center space-x-2 focus:outline-none">
          <i class="fa-solid fa-robot text-xl"></i>
          <span class="hidden sidebar-text">Chatbot</span>
        </button>
      </nav>
    </aside>

    {{-- ==== MAIN CONTENT ==== --}}
    <main id="mainContent" class="flex-1 ml-20 transition-all duration-500">

      {{-- Topbar --}}
      <div class="bg-white shadow px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <div class="flex items-center space-x-3">
          <img src="{{ asset('storage/assets/images/logo_new.png') }}" alt="Logo" class="h-8 object-contain">
          <span class="font-semibold text-lg text-[#B8352E]">Chatbot Course</span>
        </div>

        {{-- User menu --}}
        <div class="relative">
          <button id="userMenuBtn"
                  class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center hover:ring-2 hover:ring-[#B8352E] transition"
                  aria-haspopup="menu" aria-expanded="false">
            <i class="fa-regular fa-user text-gray-600"></i>
          </button>

          <div id="userMenu"
              class="hidden absolute right-0 mt-3 w-44 rounded-xl border border-gray-200 bg-white shadow-md overflow-hidden z-40"
              role="menu" aria-labelledby="userMenuBtn">
            <a href="{{ route('profile') }}"
              class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50"
              role="menuitem">
              <i class="fa-regular fa-id-badge mr-2"></i> My Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit"
                      class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50"
                      role="menuitem">
                <i class="fa-solid fa-arrow-right-from-bracket mr-2"></i> Logout
              </button>
            </form>
          </div>
        </div>
      </div>

      {{-- Page content --}}
      <div class="px-6 md:px-12 py-6">
        @yield('content')
      </div>
    </main>
  </div>

  {{-- ==== MODAL PILIH KURSUS ==== --}}
  <div id="chatbotModal"
       class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-11/12 max-w-md">
      <div class="flex justify-between items-center bg-[#B8352E] text-white px-5 py-3 rounded-t-lg">
        <h3 class="text-lg font-semibold tracking-wide">Select Course</h3>
        <button id="closeModal" class="text-white text-2xl leading-none">&times;</button>
      </div>
      <div id="courseGrid" class="p-6 grid grid-cols-2 gap-4">
        {{-- diisi dinamis dari window.__COURSES__ --}}
      </div>
    </div>
  </div>

  {{-- ==== MODAL PILIH CLO ==== --}}
  <div id="cloModal"
       class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-80">
      <div class="flex justify-between items-center bg-[#B8352E] text-white px-5 py-3 rounded-t-lg">
        <h3 class="text-lg font-semibold tracking-wide">Select CLO</h3>
        <button id="closeCloModal" class="text-white text-2xl leading-none">&times;</button>
      </div>
      <div class="p-6 grid grid-cols-2 gap-4">
        @for($i=1;$i<=4;$i++)
          <button type="button" data-clo="{{ $i }}"
            class="p-4 border rounded-lg text-center cursor-pointer hover:border-[#B8352E] transition">CLO {{ $i }}</button>
        @endfor
      </div>
    </div>
  </div>

  {{-- ==== SCRIPT ==== --}}
  <script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const texts = document.querySelectorAll('.sidebar-text');
    const mainContent = document.getElementById('mainContent');

    toggleBtn.addEventListener('click', () => {
      const collapsed = sidebar.classList.contains('w-20');
      sidebar.classList.toggle('w-20', !collapsed);
      sidebar.classList.toggle('w-64', collapsed);
      texts.forEach(t => t.classList.toggle('hidden', !collapsed));
      mainContent.classList.toggle('ml-20', !collapsed);
      mainContent.classList.toggle('ml-64', collapsed);
    });

    const userMenuBtn = document.getElementById('userMenuBtn');
    const userMenu = document.getElementById('userMenu');
    userMenuBtn.addEventListener('click', e => {
      e.stopPropagation();
      userMenu.classList.toggle('hidden');
    });
    document.addEventListener('click', e => {
      if (!userMenu.contains(e.target) && e.target !== userMenuBtn) userMenu.classList.add('hidden');
    });

    const chatbotMenu = document.getElementById("chatbotMenu");
    const chatbotModal = document.getElementById("chatbotModal");
    const cloModal = document.getElementById("cloModal");
    const closeModal = document.getElementById("closeModal");
    const closeCloModal = document.getElementById("closeCloModal");
    const courseGrid = document.getElementById("courseGrid");

    let selectedCourseId = null;

    chatbotMenu.addEventListener("click", () => {
      courseGrid.innerHTML = "";
      const list = (window.__COURSES__ || []);
      if (!list.length) {
        courseGrid.innerHTML = `<div class="col-span-full text-sm text-gray-600">
          Belum ada data mata kuliah. Silakan buka <a class="text-[#B8352E] underline" href="{{ route('courses.index') }}">Courses</a>.</div>`;
      } else {
        list.forEach(c => {
          const btn = document.createElement('button');
          btn.type = "button";
          btn.className = "p-3 border rounded-lg text-center hover:border-[#B8352E]";
          btn.textContent = c.fullname || ('Course ' + c.id);
          btn.addEventListener("click", () => {
            selectedCourseId = c.id;
            chatbotModal.classList.add("hidden");
            cloModal.classList.remove("hidden");
            cloModal.classList.add("flex");
          });
          courseGrid.appendChild(btn);
        });
      }
      chatbotModal.classList.remove("hidden");
      chatbotModal.classList.add("flex");
    });

    closeModal.addEventListener("click", () => chatbotModal.classList.add("hidden"));
    chatbotModal.addEventListener("click", e => { if (e.target === chatbotModal) chatbotModal.classList.add("hidden"); });
    closeCloModal.addEventListener("click", () => cloModal.classList.add("hidden"));
    cloModal.addEventListener("click", e => { if (e.target === cloModal) cloModal.classList.add("hidden"); });

    document.querySelectorAll("[data-clo]").forEach(btn => {
      btn.addEventListener("click", () => {
        const clo = btn.getAttribute("data-clo");
        if (!selectedCourseId) return;
        const url = "{{ url('/chatbot') }}/" + encodeURIComponent(selectedCourseId) + "?clo=" + encodeURIComponent(clo);
        window.location.href = url;
      });
    });
  </script>

  @stack('scripts')
</body>
</html>
