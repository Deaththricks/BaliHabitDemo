<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda Dashboard - BaliHabit</title>
  <link href="{{ asset('assets/css/output.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/admin/code_global.css') }}" rel="stylesheet">
  <script src="{{ asset('assets/js/admin/global_admin.js') }}" defer></script>
</head>
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased flex min-h-screen items-start relative overflow-x-hidden">

  <!-- ================= MOBILE OVERLAY ================= -->
  <div id="mobileOverlay" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-30 opacity-0 invisible transition-all duration-300 lg:hidden"></div>

  <!-- ================= SIDEBAR KIRI ================= -->
  <aside id="sidebar" class="w-[260px] bg-white border-r border-slate-100 flex-col flex-shrink-0 z-40 fixed inset-y-0 left-0 flex transform -translate-x-full lg:translate-x-0">
    <div class="pt-8 pb-6 px-6 flex flex-col gap-6">
      <a href="{{ url('/admin/dashboard') }}" class="sidebar-logo-link flex items-center gap-3 hover:opacity-80 transition">
        <div class="w-10 h-10 bg-emerald-50 rounded-full flex items-center justify-center border border-emerald-100 overflow-hidden flex-shrink-0">
          <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" class="w-full h-full rounded-full object-cover">
        </div>
        <div class="sidebar-text flex flex-col transition-opacity duration-200 whitespace-nowrap">
          <span class="text-[19px] font-extrabold tracking-tight text-[#1E293B] leading-none">
            Bali<span class="text-[#10B981]">Habit</span>
          </span>
          <span class="text-[9px] font-bold text-slate-400 tracking-[0.15em] mt-1 uppercase">
            Admin Panel
          </span>
        </div>
      </a>
      <hr class="sidebar-divider border-slate-100">
    </div>

    <!-- Menu Navigasi Admin -->
    <div class="flex-1 overflow-y-auto px-4 overflow-x-hidden">
      <p class="sidebar-text text-[10px] font-bold text-slate-500 tracking-[0.1em] mb-3 px-3 uppercase whitespace-nowrap">Menu Utama</p>
      
      <nav class="flex flex-col gap-1.5">
        <!-- Menu Aktif: Beranda -->
        <a href="{{ url('/admin/dashboard') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] bg-[#10B981] text-white transition shadow-[0_2px_10px_rgba(16,185,129,0.2)]" title="Beranda">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.592 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-bold whitespace-nowrap">Beranda</span>
        </a>

        <a href="{{ url('/admin/user-management') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[#475569] hover:bg-slate-50 hover:text-[#10B981] transition group" title="User Management">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 text-slate-400 group-hover:text-[#10B981] transition flex-shrink-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-semibold whitespace-nowrap">User Management</span>
        </a>

        <a href="{{ url('/admin/story-management') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[#475569] hover:bg-slate-50 hover:text-[#10B981] transition group" title="Story Management">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 text-slate-400 group-hover:text-[#10B981] transition flex-shrink-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-semibold whitespace-nowrap">Story Management</span>
        </a>

        <a href="{{ url('/admin/refleksi-management') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[#475569] hover:bg-slate-50 hover:text-[#10B981] transition group" title="Refleksi Management">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 text-slate-400 group-hover:text-[#10B981] transition flex-shrink-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-semibold whitespace-nowrap">Refleksi Management</span>
        </a>

        <a href="{{ url('/admin/mission-management') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[#475569] hover:bg-slate-50 hover:text-[#10B981] transition group" title="Mission Management">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 text-slate-400 group-hover:text-[#10B981] transition flex-shrink-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-semibold whitespace-nowrap">Mission Management</span>
        </a>

        <a href="{{ url('/admin/lencana-management') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[#475569] hover:bg-slate-50 hover:text-[#10B981] transition group" title="Lencana Management">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 text-slate-400 group-hover:text-[#10B981] transition flex-shrink-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-semibold whitespace-nowrap">Lencana Management</span>
        </a>
      </nav>
    </div>

    <!-- Footer Sidebar -->
    <div class="pb-8 pt-4 text-center overflow-hidden">
      <span class="sidebar-text text-[10.5px] text-slate-400 font-medium whitespace-nowrap">BaliHabit © 2026</span>
    </div>
  </aside>

  <!-- ================= AREA UTAMA (KANAN) ================= -->
  <main id="mainContent" class="flex-1 flex flex-col min-w-0 bg-[#F8FAFC] min-h-screen lg:ml-[260px]">
    
    <!-- HEADER ATAS -->
    <header class="h-[72px] bg-white border-b border-slate-100 flex items-center justify-between px-8 z-30 sticky top-0 flex-shrink-0">
      <div class="flex items-center gap-4">
        <!-- Humburger Menu Button (Tampil di Desktop & Mobile) -->
        <button id="sidebarToggleBtn" class="text-slate-500 hover:text-[#10B981] hover:bg-slate-50 transition p-2 rounded-lg focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
          </svg>
        </button>

        <!-- Breadcrumb Header -->
        <div class="hidden sm:flex items-center text-[13px] font-bold text-slate-400">
          <a href="{{ route('admin.dashboard') }}" class="hover:text-[#10B981] transition">Portal Admin</a>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 mx-2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
          <span class="text-[#10B981]">Beranda</span>
        </div>
      </div>

      <div class="flex items-center gap-6">
        <button class="relative text-slate-400 hover:text-slate-600 transition">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
          <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 border-2 border-white rounded-full"></span>
        </button>
        
        <!-- Garis Pemisah Header -->
        <div class="h-6 w-px bg-slate-200"></div>

        <!-- Profil Dropdown Container -->
        <div class="relative">
          <button id="profileDropdownBtn" class="flex items-center gap-3 cursor-pointer p-1.5 pr-3 border border-slate-100 rounded-full hover:bg-slate-50 transition focus:outline-none">
            <div class="relative flex-shrink-0"><div class="w-8 h-8 rounded-full bg-emerald-100 text-[#10B981] font-bold flex items-center justify-center text-[12px] shadow-sm overflow-hidden">@if ($adminPhoto)<img src="{{ $adminPhoto }}" alt="Foto {{ $admin->name }}" class="w-full h-full object-cover">@else{{ $adminInitials }}@endif</div>@if ($admin->no_tlp)<span class="absolute -bottom-1.5 -right-1.5 bg-[#10B981] rounded-full w-3.5 h-3.5 flex items-center justify-center border-2 border-white" title="Nomor telepon sudah diisi"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-2 h-2 text-white"><path fill-rule="evenodd" d="M19.916 4.626a.75.75 0 01.208 1.04l-9 13.5a.75.75 0 01-1.154.114l-6-6a.75.75 0 011.06-1.06l5.353 5.353 8.493-12.739a.75.75 0 011.04-.208z" clip-rule="evenodd" /></svg></span>@endif</div>
            <span class="text-[13px] font-bold text-[#1E293B] hidden sm:block truncate max-w-[150px]" title="{{ $admin->name }}">{{ $admin->name }}</span>
            <svg id="profileChevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 text-slate-400 hidden sm:block transition-transform duration-200"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
          </button>

          <div id="profileDropdownMenu" class="absolute right-0 mt-3 w-[270px] bg-white border border-slate-100 rounded-[20px] shadow-[0_10px_40px_-10px_rgba(0,0,0,0.08)] opacity-0 invisible transform scale-95 transition-all duration-200 z-50 overflow-hidden origin-top-right">
            <div class="p-4 bg-white border-b border-slate-50 flex items-center gap-3">
              <div class="w-11 h-11 rounded-full bg-emerald-100 text-[#10B981] font-bold flex items-center justify-center text-sm flex-shrink-0 overflow-hidden">@if ($adminPhoto)<img src="{{ $adminPhoto }}" alt="Foto {{ $admin->name }}" class="w-full h-full object-cover">@else{{ $adminInitials }}@endif</div>
              <div class="flex flex-col min-w-0">
                <div class="flex items-center gap-2 mb-0.5">
                  <span class="text-[14px] font-extrabold text-[#0F172A] truncate">{{ $admin->name }}</span>
                </div>
                <span class="text-[11.5px] font-medium text-slate-400 truncate">{{ $admin->email }}</span>
              </div>
            </div>
            
            <!-- Menu Navigasi -->
            <div class="p-2 flex flex-col gap-1">
              <a href="{{ url('/admin/profil') }}" class="flex items-center justify-between px-3.5 py-3 rounded-[14px] text-slate-500 hover:bg-emerald-50 hover:text-[#10B981] transition group">
                <div class="flex items-center gap-3">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-slate-400 group-hover:text-[#10B981] transition"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                  <span class="text-[13px] font-bold">Profil</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 text-slate-300 group-hover:text-[#10B981] group-hover:translate-x-0.5 transition-transform"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
              </a>
              
              <button type="button" onclick="openLogoutModal()" class="w-full flex items-center gap-3 px-3.5 py-3 rounded-[14px] text-red-500 hover:bg-red-50 transition group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                <span class="text-[13px] font-bold">Keluar</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- KONTEN UTAMA: BERANDA DASHBOARD -->
    <div class="p-8 mb-10 flex-1">
      <div class="max-w-[1200px] mx-auto flex flex-col">
        
        <!-- Judul Welcome -->
        <div class="mb-8">
          {{-- Nama panjang dipotong dengan "…" (👋 tetap terlihat); nama lengkap saat kursor diarahkan --}}
          <h1 class="text-[28px] font-extrabold text-[#0F172A] tracking-tight mb-2 flex items-center gap-2 min-w-0" title="Selamat Datang, {{ $admin->name }}">
            <span class="truncate">Selamat Datang, {{ $admin->name }}</span>
            <span class="flex-shrink-0">👋</span>
          </h1>
          <p class="text-slate-500 text-[14px]">Berikut adalah ringkasan aktivitas di aplikasi BaliHabit {{ $periodPhrase }}.</p>
        </div>

        <!-- FILTER PERIODE -->
        <div class="flex justify-end mb-5">
          <form method="GET" action="{{ route('admin.dashboard') }}" class="relative w-full sm:w-auto">
            <select name="periode" onchange="this.form.submit()" class="w-full sm:w-auto appearance-none bg-white border border-slate-200 rounded-[12px] pl-4 pr-10 py-2.5 text-[13px] font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#10B981]/20 focus:border-[#10B981] transition cursor-pointer">
              @foreach ($periods as $slug => $label)
                <option value="{{ $slug }}" @selected($slug === $period)>{{ $label }}</option>
              @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25 L12 15.75 L4.5 8.25" />
              </svg>
            </div>
          </form>
        </div>

        <!-- STATISTIK CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-5 mb-10">
          
          <!-- Card 1 (Total Anak) -->
          <div class="bg-white border border-slate-100 rounded-[20px] p-5 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <div class="flex items-start justify-between mb-4">
              <div class="w-11 h-11 bg-sky-50 rounded-[14px] flex items-center justify-center text-sky-500">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                  <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                </svg>
              </div>
              <span class="text-[11px] font-bold {{ $cards['anak']['tone'] }} px-2.5 py-1 rounded-lg">{{ $cards['anak']['badge'] }}</span>
            </div>
            <p class="text-slate-400 text-[12px] font-bold uppercase tracking-wider mb-1">Total Anak</p>
            <h3 class="text-[26px] font-extrabold text-[#0F172A] leading-none">{{ number_format($cards['anak'][$showToday ? 'now' : 'then'], 0, ',', '.') }}</h3>
            <p class="text-slate-400 text-[12px] font-medium mt-1.5 {{ $showToday ? 'invisible' : '' }}" @if ($showToday) aria-hidden="true" @endif>Sekarang: {{ number_format($cards['anak']['now'], 0, ',', '.') }}</p>
          </div>

          <!-- Card 2 (Total Orang Tua) -->
          <div class="bg-white border border-slate-100 rounded-[20px] p-5 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <div class="flex items-start justify-between mb-4">
              <div class="w-11 h-11 bg-indigo-50 rounded-[14px] flex items-center justify-center text-indigo-500">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                  <path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM14.25 8.625a3.375 3.375 0 116.75 0 3.375 3.375 0 01-6.75 0zM1.5 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a7.627 7.627 0 01-7.12 7.004H8.372a7.627 7.627 0 01-7.12-7.004L1.25 19.128v-.003z" />
                  <path d="M22.75 19.125a7.125 7.125 0 00-10.71-6.173 8.37 8.37 0 013.21 6.173v.003l-.001.119a7.628 7.628 0 01-3.254 5.922 7.63 7.63 0 007.505-6.044l.001-.119v-.003z" />
                </svg>
              </div>
              <span class="text-[11px] font-bold {{ $cards['orang_tua']['tone'] }} px-2.5 py-1 rounded-lg">{{ $cards['orang_tua']['badge'] }}</span>
            </div>
            <p class="text-slate-400 text-[12px] font-bold uppercase tracking-wider mb-1">Total Orang Tua</p>
            <h3 class="text-[26px] font-extrabold text-[#0F172A] leading-none">{{ number_format($cards['orang_tua'][$showToday ? 'now' : 'then'], 0, ',', '.') }}</h3>
            <p class="text-slate-400 text-[12px] font-medium mt-1.5 {{ $showToday ? 'invisible' : '' }}" @if ($showToday) aria-hidden="true" @endif>Sekarang: {{ number_format($cards['orang_tua']['now'], 0, ',', '.') }}</p>
          </div>

          <!-- Card 3 (Misi Selesai) -->
          <div class="bg-white border border-slate-100 rounded-[20px] p-5 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <div class="flex items-start justify-between mb-4">
              <div class="w-11 h-11 bg-amber-50 rounded-[14px] flex items-center justify-center text-amber-500">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                  <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0112 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 013.498 1.307 4.491 4.491 0 011.307 3.497A4.49 4.49 0 0121.75 12a4.49 4.49 0 01-1.549 3.397 4.491 4.491 0 01-1.307 3.497 4.491 4.491 0 01-3.497 1.307A4.49 4.49 0 0112 21.75a4.49 4.49 0 01-3.397-1.549 4.49 4.49 0 01-3.498-1.306 4.491 4.491 0 01-1.307-3.498A4.49 4.49 0 012.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 011.307-3.497 4.49 4.49 0 013.497-1.307zm7.007 6.387a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" />
                </svg>
              </div>
              <span class="text-[11px] font-bold {{ $cards['misi']['tone'] }} px-2.5 py-1 rounded-lg">{{ $cards['misi']['badge'] }}</span>
            </div>
            <p class="text-slate-400 text-[12px] font-bold uppercase tracking-wider mb-1">Misi Selesai</p>
            <h3 class="text-[26px] font-extrabold text-[#0F172A] leading-none">{{ number_format($cards['misi'][$showToday ? 'now' : 'then'], 0, ',', '.') }}</h3>
            <p class="text-slate-400 text-[12px] font-medium mt-1.5 {{ $showToday ? 'invisible' : '' }}" @if ($showToday) aria-hidden="true" @endif>Sekarang: {{ number_format($cards['misi']['now'], 0, ',', '.') }}</p>
          </div>

          <!-- Card 4 (Lencana Diberikan) -->
          <div class="bg-white border border-slate-100 rounded-[20px] p-5 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <div class="flex items-start justify-between mb-4">
              <div class="w-11 h-11 bg-rose-50 rounded-[14px] flex items-center justify-center text-rose-500">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                  <path fill-rule="evenodd" d="M10.5 2.25a.75.75 0 000 1.5h3a.75.75 0 000-1.5h-3zM3 5.25A2.25 2.25 0 015.25 3h13.5A2.25 2.25 0 0121 5.25v2.25a2.25 2.25 0 01-2.25 2.25h-.543a6.75 6.75 0 01-12.414 0H5.25A2.25 2.25 0 013 7.5V5.25zm2.25 1.5v.75c0 .414.336.75.75.75h.543a8.25 8.25 0 0011.457 0h.543a.75.75 0 00.75-.75v-.75H5.25z" clip-rule="evenodd" />
                  <path d="M12 12.75a5.25 5.25 0 005.215-4.607.75.75 0 01.737-.643h1.298v-.75H4.75v.75h1.298a.75.75 0 01.737.643A5.25 5.25 0 0012 12.75zM11.25 15v3.379l-1.689 1.689a.75.75 0 00.53 1.282h3.818a.75.75 0 00.53-1.282L12.75 18.38V15h-1.5z" />
                </svg>
              </div>
              <span class="text-[11px] font-bold {{ $cards['lencana']['tone'] }} px-2.5 py-1 rounded-lg">{{ $cards['lencana']['badge'] }}</span>
            </div>
            <p class="text-slate-400 text-[12px] font-bold uppercase tracking-wider mb-1">Lencana Diberikan</p>
            <h3 class="text-[26px] font-extrabold text-[#0F172A] leading-none">{{ number_format($cards['lencana'][$showToday ? 'now' : 'then'], 0, ',', '.') }}</h3>
            <p class="text-slate-400 text-[12px] font-medium mt-1.5 {{ $showToday ? 'invisible' : '' }}" @if ($showToday) aria-hidden="true" @endif>Sekarang: {{ number_format($cards['lencana']['now'], 0, ',', '.') }}</p>
          </div>
          
          <!-- Card 5 (Total Cerita) -->
          <div class="bg-white border border-slate-100 rounded-[20px] p-5 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <div class="flex items-start justify-between mb-4">
              <div class="w-11 h-11 bg-purple-50 rounded-[14px] flex items-center justify-center text-purple-500">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                  <path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c1.68 0 3.282.515 4.75 1.407a.75.75 0 001-.707V4.262a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z" />
                </svg>
              </div>
              <span class="text-[11px] font-bold {{ $cards['cerita']['tone'] }} px-2.5 py-1 rounded-lg">{{ $cards['cerita']['badge'] }}</span>
            </div>
            <p class="text-slate-400 text-[12px] font-bold uppercase tracking-wider mb-1">Total Cerita</p>
            <h3 class="text-[26px] font-extrabold text-[#0F172A] leading-none">{{ number_format($cards['cerita'][$showToday ? 'now' : 'then'], 0, ',', '.') }}</h3>
            <p class="text-slate-400 text-[12px] font-medium mt-1.5 {{ $showToday ? 'invisible' : '' }}" @if ($showToday) aria-hidden="true" @endif>Sekarang: {{ number_format($cards['cerita']['now'], 0, ',', '.') }}</p>
          </div>

        </div>

        <!-- RECENT ACTIVITY -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <div class="lg:col-span-2 bg-white border border-slate-100 rounded-[24px] shadow-sm p-8">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-[18px] font-extrabold text-[#0F172A]">Aktivitas Pengguna Terbaru</h2>
              <a href="{{ url('/admin/aktivitas-pengguna') }}" class="text-[13px] font-bold text-[#10B981] hover:underline">Lihat Semua</a>
            </div>
            <div class="flex flex-col gap-4">
              <!-- 3 aktivitas terbaru (App\Support\ActivityLog); hijau = Orang Tua, oranye = Anak -->
              @forelse ($aktivitas as $item)
              <div class="flex items-center justify-between gap-4 p-4 bg-slate-50 rounded-[16px]">
                <div class="flex items-center gap-4 min-w-0">
                  <div class="w-10 h-10 rounded-full {{ $item['role'] === 'Anak' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-[#10B981]' }} flex items-center justify-center font-bold flex-shrink-0 overflow-hidden">
                    @if ($item['photo'])
                      <img src="{{ $item['photo'] }}" alt="Foto {{ $item['name'] }}" class="w-full h-full object-cover">
                    @else
                      {{ $item['initial'] }}
                    @endif
                  </div>
                  {{-- Nama panjang dipotong dengan "…"; nama lengkap muncul saat kursor diarahkan --}}
                  <div class="min-w-0">
                    <h4 class="text-[14px] font-bold text-slate-800 truncate" title="{{ $item['name'] }}">{{ $item['name'] }} ({{ $item['role'] }})</h4>
                    <p class="text-[12px] text-slate-500 truncate" title="{{ $item['action'] }}">{{ $item['action'] }}</p>
                  </div>
                </div>
                <span class="text-[12px] font-bold text-slate-400 whitespace-nowrap">{{ $item['time'] }}</span>
              </div>
              @empty
              <p class="text-[13px] font-medium text-slate-400">Belum ada aktivitas.</p>
              @endforelse
            </div>
          </div>

          <!-- QUICK ACTIONS -->
          <div class="bg-emerald-500 border border-emerald-600 rounded-[24px] shadow-sm p-8 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-32 h-32"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm0 13.5a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5Z" clip-rule="evenodd" /></svg>
            </div>
            <div>
              <h2 class="text-[20px] font-extrabold mb-2 relative z-10">Aksi Cepat</h2>
              <p class="text-[13.5px] text-emerald-100 font-medium relative z-10 mb-8">Kelola dan kustomisasi konten aplikasi BaliHabit dengan cepat dari sini.</p>
            </div>
            <div class="flex flex-col gap-3 relative z-10">
              <a href="{{ route('admin.badges.create') }}" class="flex items-center justify-between bg-white/20 hover:bg-white/30 transition p-4 rounded-[16px] font-bold text-[14px]">
                Tambah Lencana Baru
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
              </a>
              <a href="{{ route('admin.stories.create') }}" class="flex items-center justify-between bg-white/20 hover:bg-white/30 transition p-4 rounded-[16px] font-bold text-[14px]">
                Buat Cerita (Story)
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>

  <!-- ================= POPUP KONFIRMASI KELUAR (LOGOUT) ================= -->
  <div id="logoutModal" class="fixed inset-0 z-[60] hidden">
    <!-- Backdrop -->
    <div id="logoutBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>

    <div class="fixed inset-0 z-10 flex items-center justify-center p-4 sm:p-0">
      <!-- Modal Box -->
      <div id="logoutContent" class="relative bg-white rounded-[24px] shadow-xl w-full max-w-sm transform scale-95 opacity-0 transition-all duration-300 flex flex-col p-8 text-center">
        
        <!-- Icon Peringatan Keluar (Merah) -->
        <div class="w-16 h-16 rounded-full bg-red-50 text-red-500 flex items-center justify-center mx-auto mb-5 border-[4px] border-red-100/50">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-8 h-8 ml-1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
          </svg>
        </div>

        <!-- Teks Konfirmasi -->
        <h3 class="text-[20px] font-extrabold text-[#0F172A] tracking-tight mb-2">Keluar Akun?</h3>
        <p class="text-[13.5px] text-slate-500 font-medium mb-8 leading-relaxed">
          Apakah Anda yakin ingin keluar dari Admin Panel? Anda harus masuk kembali untuk mengakses sistem.
        </p>

        <!-- Tombol Aksi Modal -->
        <div class="flex items-center justify-center gap-3">
          <button type="button" onclick="closeLogoutModal()" class="flex-1 px-5 py-3 rounded-[12px] border border-slate-200 text-slate-600 text-[13.5px] font-bold hover:bg-slate-50 hover:text-[#0F172A] transition shadow-sm">
            Batal
          </button>
          <button type="button" onclick="confirmLogout()" class="flex-1 px-5 py-3 rounded-[12px] bg-red-500 hover:bg-red-600 text-white text-[13.5px] font-bold transition shadow-sm shadow-red-500/20">
            Ya, Keluar
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Form logout Admin (POST + CSRF): dikirim oleh tombol "Ya, Keluar" lewat confirmLogout() -->
  <form id="adminLogoutForm" action="{{ route('admin.logout') }}" method="POST" class="hidden">@csrf</form>
</body>
</html>