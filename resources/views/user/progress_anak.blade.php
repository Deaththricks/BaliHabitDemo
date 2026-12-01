<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Progress Anak - BaliHabit</title>
  <link href="{{ asset('assets/css/output.css') }}" rel="stylesheet">
  <style>
    /* Menyembunyikan scrollbar untuk slider horizontal */
    .hide-scroll::-webkit-scrollbar { display: none; }
    .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
  </style>
</head>
<body class="bg-slate-50 text-[#1F2937] min-h-screen flex flex-col relative">

<!-- ================= NAV BAR ================= -->
  <nav class="flex justify-between items-center px-4 sm:px-6 py-4 max-w-6xl mx-auto w-full sticky top-0 z-40 bg-slate-50/90 backdrop-blur-md">

    <!-- KIRI: Logo & Nama Brand -->
    <a href="{{ url('/dashboard') }}" class="flex items-center gap-2.5 z-10 hover:opacity-80 transition cursor-pointer">
      <div class="w-9 h-9 bg-emerald-50 rounded-full flex items-center justify-center border border-emerald-100 overflow-hidden p-0.5">
        <img
          src="{{ asset('assets/images/logo.png') }}"
          alt="Logo BaliHabit"
          class="w-full h-full rounded-full object-cover"
        />
      </div>
      <span class="text-xl font-extrabold tracking-tight text-[#1F2937]">Bali<span class="text-[#10B981]">Habit</span></span>
    </a>

    <!-- TENGAH: Menu Utama (Desktop) -->
    <div class="hidden lg:flex absolute left-1/2 -translate-x-1/2 items-center gap-8 text-sm font-bold text-slate-500 w-max">
      <a href="{{ url('/dashboard') }}" class="hover:text-[#10B981] transition">Beranda Orang Tua</a>
      <a href="{{ url('/halaman-anak') }}" class="text-[#10B981] transition">Profil Anak</a>
      <a href="{{ url('/profil-orangtua') }}" class="hover:text-[#10B981] transition">Profil Saya</a>
    </div>

    <!-- KANAN: Tombol Keluar & Hamburger -->
    <div class="flex items-center gap-4 z-10">
      <!-- Tombol Keluar (Desktop) -->
      <button onclick="openLogoutModal()" class="hidden lg:flex items-center gap-1.5 text-slate-400 hover:text-red-500 transition group cursor-pointer" title="Keluar">
        <span class="hidden xl:block group-hover:text-red-500">Keluar</span>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
        </svg>
      </button>

      <!-- Tombol Hamburger (Mobile) -->
      <button id="hamburgerBtn" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-full border border-gray-200 bg-white text-slate-600 hover:bg-gray-50 transition cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
      </button>
    </div>
  </nav>

  <!-- ================= KONTEN UTAMA ================= -->
  <main class="max-w-6xl mx-auto px-4 sm:px-6 pt-4 pb-16 w-full flex-grow">

    <!-- Tombol Kembali Dinamis -->
    <a href="{{ request('from') === 'dashboard' ? url('/dashboard') : url('/halaman-anak') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-[#10B981] font-bold text-sm mb-6 transition cursor-pointer">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
      Kembali ke Halaman Sebelumnya
    </a>

    <header class="mb-8">
      <h1 class="text-3xl md:text-4xl font-extrabold text-[#1F2937] mb-2 tracking-tight">Progress Anak</h1>
      <p class="text-slate-500 text-sm md:text-base">Lihat perkembangan kebiasaan baik anak.</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-start">

      <!-- ================= KOLOM KIRI ================= -->
      <div class="lg:col-span-2 space-y-6 md:space-y-8">

        <!-- KARTU PROFIL -->
        <div class="bg-white border border-gray-100 rounded-3xl p-5 md:p-6 shadow-sm flex justify-between items-center">
          <div class="flex items-center gap-4">
            @php $isGirl = $child->gender === 'female'; @endphp
            <div class="relative w-14 h-14 {{ $isGirl ? 'bg-orange-50' : 'bg-cyan-50' }} rounded-full flex items-center justify-center text-3xl flex-shrink-0">
              @if ($child->profile_picture)
                <img src="{{ asset('storage/' . $child->profile_picture) }}" alt="Foto {{ $child->name }}" class="w-full h-full rounded-full object-cover">
              @else
                {{ $isGirl ? '👧🏼' : '👦🏽' }}
              @endif
              {{-- Green dot = the kid did something today (D-56), not "online" --}}
              @if ($activeToday)
                <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-[#10B981] border-2 border-white rounded-full" title="Aktif hari ini" role="img" aria-label="Aktif hari ini"></div>
              @endif
            </div>
            <div>
              <h2 class="font-extrabold text-xl text-[#1F2937]">{{ $child->name }}</h2>
              <div class="flex items-center gap-2 mt-1">
                <span class="text-xs text-slate-500 font-medium">{{ $child->birth_date->age }} tahun</span>
                <span class="bg-yellow-50 text-yellow-700 px-2.5 py-0.5 rounded-md text-[10px] font-extrabold flex items-center gap-1 border border-yellow-100">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3 h-3 text-yellow-500"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg>
                  {{ $totalStars }} Bintang
                </span>
              </div>
            </div>
          </div>
          <a href="{{ route('children.edit', $child->child_id) }}" class="border border-emerald-200 bg-emerald-50 text-[#10B981] font-bold py-2 px-4 rounded-full text-xs hover:bg-emerald-100 transition flex items-center gap-1.5 flex-shrink-0 cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
            Edit
          </a>
        </div>

        <!-- RINGKASAN PROGRESS -->
        <div>
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <h3 class="text-[11px] font-extrabold text-slate-500 uppercase tracking-widest">Ringkasan Progress</h3>

            <!-- Tab Filter Waktu -->
            <div class="flex w-full sm:w-auto bg-white border border-gray-100 p-1 rounded-2xl shadow-sm">
              <button type="button" id="btn-hari-ini" onclick="changeTab('hari-ini')" class="flex-1 sm:flex-initial text-center px-3.5 py-2 sm:py-1.5 rounded-xl text-xs font-bold text-slate-500 bg-transparent hover:text-slate-700 transition cursor-pointer">
                Hari Ini
              </button>
              <button type="button" id="btn-minggu-ini" onclick="changeTab('minggu-ini')" class="flex-1 sm:flex-initial text-center px-3.5 py-2 sm:py-1.5 rounded-xl text-xs font-bold text-slate-500 bg-transparent hover:text-slate-700 transition cursor-pointer">
                Minggu Ini
              </button>
              <button type="button" id="btn-keseluruhan" onclick="changeTab('keseluruhan')" class="flex-1 sm:flex-initial text-center px-3.5 py-2 sm:py-1.5 rounded-xl text-xs font-bold bg-[#10B981] text-white shadow-sm transition cursor-pointer">
                Keseluruhan
              </button>
            </div>
          </div>

          <!-- 1. KONTEN: HARI INI (3 Card) -->
          <div id="content-hari-ini" class="hidden grid-cols-3 gap-3 md:gap-4">
            <div class="bg-white border border-gray-100 rounded-[1.5rem] p-4 text-center shadow-sm">
              <div class="w-10 h-10 mx-auto bg-emerald-50 rounded-xl flex items-center justify-center mb-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-[#10B981]"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg></div>
              <p class="font-extrabold text-2xl text-[#1F2937]">{{ $summary['hari-ini']['cerita'] }}</p>
              <p class="text-[11px] md:text-xs text-slate-500 font-medium">Cerita Selesai</p>
            </div>
            <div class="bg-white border border-gray-100 rounded-[1.5rem] p-4 text-center shadow-sm">
              <div class="w-10 h-10 mx-auto bg-teal-50 rounded-xl flex items-center justify-center mb-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-teal-600"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
              <p class="font-extrabold text-2xl text-[#1F2937]">{{ $summary['hari-ini']['misi'] }}</p>
              <p class="text-[11px] md:text-xs text-slate-500 font-medium">Misi Selesai</p>
            </div>
            <div class="bg-white border border-gray-100 rounded-[1.5rem] p-4 text-center shadow-sm">
              <div class="w-10 h-10 mx-auto bg-yellow-50 rounded-xl flex items-center justify-center mb-2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-yellow-500"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg></div>
              <p class="font-extrabold text-2xl text-[#1F2937]">{{ $summary['hari-ini']['bintang'] }}</p>
              <p class="text-[11px] md:text-xs text-slate-500 font-medium">Total Bintang</p>
            </div>
          </div>

          <!-- 2. KONTEN: MINGGU INI (3 Card) -->
          <div id="content-minggu-ini" class="hidden grid-cols-3 gap-3 md:gap-4">
            <div class="bg-white border border-gray-100 rounded-[1.5rem] p-4 text-center shadow-sm">
              <div class="w-10 h-10 mx-auto bg-emerald-50 rounded-xl flex items-center justify-center mb-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-[#10B981]"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg></div>
              <p class="font-extrabold text-2xl text-[#1F2937]">{{ $summary['minggu-ini']['cerita'] }}</p>
              <p class="text-[11px] md:text-xs text-slate-500 font-medium">Cerita Selesai</p>
            </div>
            <div class="bg-white border border-gray-100 rounded-[1.5rem] p-4 text-center shadow-sm">
              <div class="w-10 h-10 mx-auto bg-teal-50 rounded-xl flex items-center justify-center mb-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-teal-600"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
              <p class="font-extrabold text-2xl text-[#1F2937]">{{ $summary['minggu-ini']['misi'] }}</p>
              <p class="text-[11px] md:text-xs text-slate-500 font-medium">Misi Selesai</p>
            </div>
            <div class="bg-white border border-gray-100 rounded-[1.5rem] p-4 text-center shadow-sm">
              <div class="w-10 h-10 mx-auto bg-yellow-50 rounded-xl flex items-center justify-center mb-2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-yellow-500"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg></div>
              <p class="font-extrabold text-2xl text-[#1F2937]">{{ $summary['minggu-ini']['bintang'] }}</p>
              <p class="text-[11px] md:text-xs text-slate-500 font-medium">Total Bintang</p>
            </div>
          </div>

          <!-- 3. KONTEN: KESELURUHAN (3 Card), the tab shown when the page opens -->
          <div id="content-keseluruhan" class="grid grid-cols-3 gap-3 md:gap-4">
            <div class="bg-white border border-gray-100 rounded-[1.5rem] p-4 text-center shadow-sm">
              <div class="w-10 h-10 mx-auto bg-emerald-50 rounded-xl flex items-center justify-center mb-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-[#10B981]"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg></div>
              <p class="font-extrabold text-2xl text-[#1F2937]">{{ $summary['keseluruhan']['cerita'] }}</p>
              <p class="text-[11px] md:text-xs text-slate-500 font-medium">Cerita Selesai</p>
            </div>
            <div class="bg-white border border-gray-100 rounded-[1.5rem] p-4 text-center shadow-sm">
              <div class="w-10 h-10 mx-auto bg-teal-50 rounded-xl flex items-center justify-center mb-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-teal-600"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
              <p class="font-extrabold text-2xl text-[#1F2937]">{{ $summary['keseluruhan']['misi'] }}</p>
              <p class="text-[11px] md:text-xs text-slate-500 font-medium">Misi Selesai</p>
            </div>
            <div class="bg-white border border-gray-100 rounded-[1.5rem] p-4 text-center shadow-sm">
              <div class="w-10 h-10 mx-auto bg-yellow-50 rounded-xl flex items-center justify-center mb-2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-yellow-500"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" /></svg></div>
              <p class="font-extrabold text-2xl text-[#1F2937]">{{ $summary['keseluruhan']['bintang'] }}</p>
              <p class="text-[11px] md:text-xs text-slate-500 font-medium">Total Bintang</p>
            </div>
          </div>
        </div>
      </div>

      <!-- ================= KOLOM KANAN ================= -->
      <div class="lg:col-span-1 space-y-6 md:space-y-8 lg:sticky lg:top-24 min-w-0">

        <!-- KARTU LENCANA -->
        <div class="bg-white border border-gray-100 rounded-[1.5rem] p-6 shadow-sm overflow-hidden">
          <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-[#1F2937]">Lencana</h3>
            <a href="javascript:void(0)" onclick="openBadgeModal()" class="text-xs font-bold text-[#10B981] flex items-center gap-1 hover:underline cursor-pointer">
              Lihat Semua
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
            </a>
          </div>

          <!-- SLIDER HORIZONTAL -->
          <div id="badgeSlider" class="flex gap-4 overflow-x-auto pb-4 snap-x hide-scroll w-full cursor-grab active:cursor-grabbing select-none">

            @forelse ($badges as $badge)
            @if ($badge->earned)
            <div class="flex-none w-[130px] border border-[#10B981] rounded-3xl p-4 text-center snap-center flex flex-col items-center shadow-sm bg-white pointer-events-none">
              <x-badge-icon :icon="$badge->icon" class="w-12 h-12 rounded-full mb-3" svg-class="w-6 h-6" />
              <h4 class="font-extrabold text-[13px] text-[#1F2937] leading-snug mb-1">{{ $badge->name }}</h4>
              <p class="text-[10px] text-slate-400 mb-3">{{ $badge->minimum_stars }} Bintang</p>
              <div class="bg-emerald-100 text-[#10B981] text-[10px] font-bold py-1.5 px-3 rounded-full w-full mt-auto">Diperoleh</div>
            </div>
            @else
            <div class="flex-none w-[130px] border border-gray-100 rounded-3xl p-4 text-center snap-center flex flex-col items-center shadow-sm bg-white opacity-70 pointer-events-none">
              <div class="w-12 h-12 rounded-full bg-slate-50 border border-slate-100 flex items-center justify-center mb-3"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-slate-400"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg></div>
              <h4 class="font-bold text-[13px] text-slate-500 leading-snug mb-1">{{ $badge->name }}</h4>
              <p class="text-[10px] text-slate-400 mb-3">{{ $badge->minimum_stars }} Bintang</p>
              <div class="bg-slate-100 text-slate-500 text-[10px] font-bold py-1.5 px-3 rounded-full w-full mt-auto tracking-tight">Belum Diperoleh</div>
            </div>
            @endif
            @empty
            <p class="text-xs text-slate-400">Belum ada lencana.</p>
            @endforelse

          </div>
        </div>

        <a href="{{ route('children.learn', ['anak' => $child->child_id, 'from' => request('from')]) }}" title="Belajar Bersama {{ $child->name }}" class="w-full bg-[#10B981] text-white font-extrabold py-4 px-5 rounded-2xl hover:bg-[#059669] transition shadow-md flex justify-center items-center gap-2 cursor-pointer">
          {{-- Nama panjang dipotong dengan "…" supaya tombol tetap satu baris --}}
          <span class="truncate min-w-0">Belajar Bersama {{ $child->name }}</span>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
        </a>
      </div>
    </div>
  </main>

  <!-- ================= FOOTER UTAMA ================= -->
  <footer class="bg-slate-50 pt-10 pb-16 mt-auto border-t border-gray-100">
    <div class="max-w-md mx-auto px-4 text-center flex flex-col items-center gap-3">
      <p class="text-[#1F2937] font-bold text-sm tracking-tight">
        BaliHabit <span class="text-slate-300 font-normal mx-1.5">•</span> <span class="font-semibold text-slate-500">© 2026</span>
      </p>
      <div class="flex flex-wrap justify-center items-center gap-2 text-xs font-bold text-[#10B981]">
        <a href="{{ route('privacy') }}" class="hover:underline transition">Kebijakan Privasi</a>
        <span class="text-slate-300">•</span>
        <a href="{{ route('terms') }}" class="hover:underline transition">Ketentuan Layanan</a>
      </div>
      <div class="flex flex-wrap justify-center items-center gap-2 text-xs font-bold text-[#10B981]">
        <a href="{{ url('/halaman-bantuan') }}" class="hover:underline transition">Bantuan Ayah & Bunda</a>
      </div>
    </div>
  </footer>

  <!-- ================= MODAL / POPUP SEMUA LENCANA ================= -->
  <div id="badgeModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4 sm:p-6">
    <div id="badgeBackdrop" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm opacity-0 transition-opacity duration-300 cursor-pointer" onclick="closeBadgeModal()"></div>
    <div id="badgeContent" class="relative w-full max-w-3xl bg-white rounded-3xl shadow-2xl flex flex-col max-h-[85vh] transform scale-95 opacity-0 transition-all duration-300">
      <div class="flex justify-between items-center p-6 border-b border-gray-100 flex-shrink-0">
        <div>
          <h2 class="text-xl font-extrabold text-[#1F2937]">Semua Lencana</h2>
          <p class="text-xs text-slate-500 mt-1">Koleksi pencapaian kebiasaan baik anak.</p>
        </div>
        <button onclick="closeBadgeModal()" class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center text-slate-500 hover:bg-gray-200 hover:text-red-500 transition cursor-pointer">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
      </div>
      <div class="p-6 overflow-y-auto flex-grow">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
          @forelse ($badges as $badge)
          @if ($badge->earned)
          <div class="border border-[#10B981] bg-emerald-50/20 rounded-3xl p-4 text-center flex flex-col items-center">
            <x-badge-icon :icon="$badge->icon" class="w-14 h-14 rounded-full mb-3" svg-class="w-7 h-7" />
            <h4 class="font-extrabold text-[13px] text-[#1F2937] leading-snug mb-1">{{ $badge->name }}</h4>
            <p class="text-[10px] text-slate-500 mb-3">{{ $badge->minimum_stars }} Bintang</p>
            <div class="bg-emerald-100 text-[#10B981] text-[10px] font-bold py-1.5 px-3 rounded-full w-full mt-auto">Diperoleh</div>
          </div>
          @else
          <div class="border border-gray-100 bg-white rounded-3xl p-4 text-center opacity-70 flex flex-col items-center">
            <div class="w-14 h-14 bg-slate-50 rounded-full flex items-center justify-center mb-3 border border-slate-100"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-slate-300"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg></div>
            <h4 class="font-bold text-[13px] text-slate-500 leading-snug mb-1">{{ $badge->name }}</h4>
            <p class="text-[10px] text-slate-400 mb-3">{{ $badge->minimum_stars }} Bintang</p>
            <div class="bg-slate-100 text-slate-500 text-[10px] font-bold py-1.5 px-3 rounded-full w-full mt-auto">Belum</div>
          </div>
          @endif
          @empty
          <p class="text-xs text-slate-400">Belum ada lencana.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <!-- ================= POPUP MENU NAVIGASI (Mobile) ================= -->
  <div id="mobileMenu" class="fixed inset-0 z-50 hidden lg:hidden">
    <div id="menuBackdrop" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>

    <div id="menuContent" class="absolute top-4 left-4 right-4 bg-white rounded-3xl p-5 shadow-2xl transform -translate-y-[150%] transition-transform duration-300 flex flex-col gap-5">
      <div class="flex justify-between items-center border-b border-gray-100 pb-4">
        <a href="{{ url('/dashboard') }}" class="flex items-center gap-3">
          <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center text-xl overflow-hidden">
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
        <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 font-bold hover:bg-slate-50 transition">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
          Beranda Orang Tua
        </a>
        <a href="{{ url('/halaman-anak') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[#10B981] bg-emerald-50 font-bold transition">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm3.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75z" />
          </svg>
          Profil Anak
        </a>
        <a href="{{ url('/profil-orangtua') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 font-bold hover:bg-slate-50 transition">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
          Profil Saya
        </a>
      </div>
      <div class="mt-2 pt-2 border-t border-gray-100">
        <button onclick="openLogoutModal()" class="w-full flex justify-center items-center gap-3 px-4 py-3.5 rounded-2xl text-red-500 font-bold border border-red-100 hover:bg-red-50 transition cursor-pointer">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" /></svg>
          Keluar Akun
        </button>
      </div>
    </div>
  </div>

  <!-- ================= POPUP KONFIRMASI KELUAR ================= -->
  <div id="logoutModal" class="fixed inset-0 z-[60] hidden flex items-center justify-center p-4">
    <div id="logoutBackdrop" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>

    <div id="logoutContent" class="bg-white rounded-[2rem] p-6 w-full max-w-[320px] relative z-10 transform scale-95 opacity-0 transition-all duration-300 flex flex-col items-center text-center shadow-2xl">
      <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center text-red-500 mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
        </svg>
      </div>
      <h3 class="text-xl font-extrabold text-[#1F2937] mb-2 tracking-tight">Keluar Akun?</h3>
      <p class="text-sm text-slate-500 mb-7 leading-relaxed">Apakah Anda yakin ingin keluar dari aplikasi BaliHabit?</p>

      <div class="flex gap-3 w-full">
        <button onclick="closeLogoutModal()" class="flex-1 bg-slate-50 text-slate-500 font-bold py-3.5 rounded-2xl hover:bg-slate-100 transition border border-slate-100 cursor-pointer">
          Batal
        </button>
        <button onclick="document.getElementById('logoutForm').submit()" class="flex-1 bg-red-500 text-white font-extrabold py-3.5 rounded-2xl hover:bg-red-600 transition shadow-sm shadow-red-200 cursor-pointer">
          Ya, Keluar
        </button>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/js/script.js') }}"></script>

  <script>
    // Fungsi untuk membuka popup lencana
    function openBadgeModal() {
      const modal = document.getElementById('badgeModal');
      const backdrop = document.getElementById('badgeBackdrop');
      const content = document.getElementById('badgeContent');

      modal.classList.remove('hidden');
      modal.classList.add('flex');

      void modal.offsetWidth;

      backdrop.classList.remove('opacity-0');

      content.classList.remove('opacity-0', 'scale-95');
      content.classList.add('opacity-100', 'scale-100');
    }

    // Fungsi untuk menutup popup lencana
    function closeBadgeModal() {
      const modal = document.getElementById('badgeModal');
      const backdrop = document.getElementById('badgeBackdrop');
      const content = document.getElementById('badgeContent');

      backdrop.classList.add('opacity-0');

      content.classList.remove('opacity-100', 'scale-100');
      content.classList.add('opacity-0', 'scale-95');

      setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
      }, 300);
    }

    // Drag the badge row sideways with the mouse (D-56). Phones swipe on their own.
    // Lives here because the old link pointed to a file name that doesn't exist.
    (function () {
      const slider = document.getElementById('badgeSlider');
      if (!slider) return;
      let isDown = false;
      let startX = 0;
      let startScroll = 0;

      function stopDrag() {
        isDown = false;
        slider.style.scrollSnapType = '';   // back to the snap from the "snap-x" class
      }

      slider.addEventListener('mousedown', (e) => {
        isDown = true;
        slider.style.scrollSnapType = 'none';   // snapping would fight the drag
        startX = e.pageX - slider.offsetLeft;
        startScroll = slider.scrollLeft;
      });
      slider.addEventListener('mouseleave', stopDrag);
      slider.addEventListener('mouseup', stopDrag);
      slider.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - slider.offsetLeft;
        slider.scrollLeft = startScroll - (x - startX) * 1.5;
      });
    })();

    // Fungsi untuk mengubah tab perkembangan
    function changeTab(tabName) {
      const tabs = ['hari-ini', 'minggu-ini', 'keseluruhan'];

      tabs.forEach(tab => {
        const btn = document.getElementById(`btn-${tab}`);
        const content = document.getElementById(`content-${tab}`);

        if (tab === tabName) {
          btn.classList.add('bg-[#10B981]', 'text-white', 'shadow-sm');
          btn.classList.remove('text-slate-500', 'bg-transparent', 'hover:text-slate-700');

          content.classList.remove('hidden');
          content.classList.add('grid');
        } else {
          btn.classList.remove('bg-[#10B981]', 'text-white', 'shadow-sm');
          btn.classList.add('text-slate-500', 'bg-transparent', 'hover:text-slate-700');

          content.classList.add('hidden');
          content.classList.remove('grid');
        }
      });
    }
  </script>
  <!-- Form logout (POST + CSRF): dipakai tombol "Ya, Keluar" -->
  <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
</body>
</html>