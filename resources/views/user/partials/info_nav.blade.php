{{--
  Top bar for pages anyone can open, like Kebijakan Privasi and Ketentuan Layanan (D-58):
  the parent menu (Beranda Orang Tua, Profil Anak, Profil Saya, Keluar) when a parent is
  logged in, otherwise the public menu (Beranda, Cerita, Tentang Kami, Masuk, Daftar).
  Goes with user.partials.info_menus at the end of the page.
--}}
@if (auth()->user()?->role === 'parent')
  @include('user.partials.parent_nav')
@else
  <!-- ================= NAV BAR ================= -->
    <nav class="flex justify-between items-center px-6 py-4 max-w-6xl mx-auto w-full bg-white/80 backdrop-blur-md sticky top-0 z-40">

      <!-- KIRI: Logo & Nama Brand -->
      <a href="{{ url('/') }}" class="flex items-center gap-2.5 z-10 hover:opacity-80 transition cursor-pointer">
        <div class="w-9 h-9 bg-emerald-50 rounded-full flex items-center justify-center border border-emerald-100 overflow-hidden p-0.5">
          <img
            src="{{ asset('assets/images/logo.png') }}"
            alt="Logo BaliHabit"
            class="w-full h-full rounded-full object-cover"
          />
        </div>
        <span class="text-xl font-extrabold tracking-tight text-[#1F2937]">Bali<span class="text-[#10B981]">Habit</span></span>
      </a>

     <!-- Bagian Tengah: Menu Navigasi Desktop -->
      <div class="hidden lg:flex items-center gap-8 text-sm font-bold text-slate-500">
        <a href="{{ url('/') }}" class="hover:text-[#10B981] transition">Beranda</a>
        <a href="{{ url('/cerita') }}" class="hover:text-[#10B981] transition">Cerita</a>
        <a href="{{ url('/tentang') }}" class="hover:text-[#10B981] transition">Tentang Kami</a>
      </div>

      <!-- Bagian Kanan: Tombol & Menu Burger -->
      <div class="flex items-center gap-3">
       <div class="flex items-center gap-3">
        <a href="{{ url('/login') }}" class="hidden sm:block px-5 py-2 rounded-full border border-gray-200 text-sm font-semibold hover:bg-gray-50 transition bg-white cursor-pointer">
          Masuk
        </a>

        <a href="{{ url('/registrasi') }}" class="hidden sm:block px-5 py-2 rounded-full bg-[#10B981] text-white text-sm font-semibold hover:bg-[#059669] transition shadow-sm cursor-pointer">
          Daftar
        </a>

        <button id="hamburgerBtn" class="lg:hidden p-2 rounded-full border border-emerald-100 text-[#10B981] bg-emerald-50 cursor-pointer">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
        </button>
      </div>
      </div>
    </nav>
@endif
