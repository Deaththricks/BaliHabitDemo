{{--
  Mobile menu (and, for a logged-in parent, the logout popup and form) for pages anyone
  can open (D-58). Goes with user.partials.info_nav; script.js runs the menu.
--}}
@if (auth()->user()?->role === 'parent')
  @include('user.partials.parent_menus')
@else
  <!-- ================= POPUP MENU NAVIGASI (Mobile) ================= -->
    <div id="mobileMenu" class="fixed inset-0 z-[60] hidden lg:hidden">
      <div id="menuBackdrop" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>

      <div id="menuContent" class="absolute top-4 left-4 right-4 bg-white rounded-[2rem] p-5 shadow-2xl transform -translate-y-[150%] transition-transform duration-300 flex flex-col">

        <!-- Header (Logo Clickable + Tombol Close) -->
        <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-4">
          <a href="{{ url('/') }}" class="flex items-center gap-3 !bg-transparent hover:opacity-80 transition cursor-pointer">
            <div class="w-10 h-10 rounded-full flex items-center justify-center overflow-hidden">
              <img src="{{ asset('assets/images/logo.png') }}" alt="Logo BaliHabit" class="w-full h-full rounded-full object-cover">
            </div>
            <div>
              <h2 class="text-lg font-extrabold text-[#1F2937] tracking-tight">Bali<span class="text-[#10B981]">Habit</span></h2>
              <p class="text-[10px] text-slate-500 font-medium">Menu Navigasi</p>
            </div>
          </a>
          <button id="closeMenuBtn" class="w-8 h-8 bg-gray-50 rounded-full flex items-center justify-center text-slate-500 hover:bg-gray-200 transition cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
          </button>
        </div>

        <div class="flex flex-col gap-2">
          <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-500 font-bold hover:bg-slate-50 transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
            Beranda
          </a>

          <a href="{{ url('/cerita') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-500 font-bold hover:bg-slate-50 transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg>
            Cerita
          </a>

          <a href="{{ url('/tentang') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-500 font-bold hover:bg-slate-50 transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
            Tentang Kami
          </a>
        </div>

        <div class="h-px bg-gray-100 my-5"></div>

        <div class="flex flex-col gap-3">
          <a href="{{ url('/login') }}" class="w-full text-center border-2 border-[#10B981] text-[#10B981] font-bold py-3.5 rounded-xl hover:bg-emerald-50 transition cursor-pointer">
            Masuk
          </a>
          <a href="{{ url('/registrasi') }}" class="w-full text-center bg-[#10B981] text-white font-bold py-3.5 rounded-xl hover:bg-[#059669] transition shadow-md cursor-pointer">
            Daftar
          </a>
        </div>
      </div>
    </div>
@endif
