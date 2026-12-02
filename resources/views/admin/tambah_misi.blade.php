<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Misi - BaliHabit</title>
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

    <div class="flex-1 overflow-y-auto px-4 overflow-x-hidden">
      <p class="sidebar-text text-[10px] font-bold text-slate-500 tracking-[0.1em] mb-3 px-3 uppercase whitespace-nowrap">Menu Utama</p>
      
      <nav class="flex flex-col gap-1.5">
        <a href="{{ url('/admin/dashboard') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[#475569] hover:bg-slate-50 hover:text-[#10B981] transition group" title="Beranda">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 flex-shrink-0 text-slate-400 group-hover:text-[#10B981] transition">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.592 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-semibold whitespace-nowrap">Beranda</span>
        </a>

        <a href="{{ url('/admin/user-management') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[#475569] hover:bg-slate-50 hover:text-[#10B981] transition group" title="User Management">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 flex-shrink-0 text-slate-400 group-hover:text-[#10B981] transition">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-semibold whitespace-nowrap">User Management</span>
        </a>

        <a href="{{ url('/admin/story-management') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[#475569] hover:bg-slate-50 hover:text-[#10B981] transition group" title="Story Management">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 flex-shrink-0 text-slate-400 group-hover:text-[#10B981] transition">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-semibold whitespace-nowrap">Story Management</span>
        </a>

        <a href="{{ url('/admin/refleksi-management') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[#475569] hover:bg-slate-50 hover:text-[#10B981] transition group" title="Refleksi Management">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 flex-shrink-0 text-slate-400 group-hover:text-[#10B981] transition">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-semibold whitespace-nowrap">Refleksi Management</span>
        </a>

        <a href="{{ url('/admin/mission-management') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] bg-[#10B981] text-white transition shadow-[0_2px_10px_rgba(16,185,129,0.2)]" title="Mission Management">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-bold whitespace-nowrap">Mission Management</span>
        </a>

        <a href="{{ url('/admin/lencana-management') }}" class="sidebar-menu-link flex items-center gap-3.5 px-4 py-3 rounded-[14px] text-[#475569] hover:bg-slate-50 hover:text-[#10B981] transition group" title="Lencana Management">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 flex-shrink-0 text-slate-400 group-hover:text-[#10B981] transition">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
          </svg>
          <span class="sidebar-text text-[13.5px] font-semibold whitespace-nowrap">Lencana Management</span>
        </a>
      </nav>
    </div>

    <div class="pb-8 pt-4 text-center overflow-hidden">
      <span class="sidebar-text text-[10.5px] text-slate-400 font-medium whitespace-nowrap">BaliHabit © 2026</span>
    </div>
  </aside>

  <!-- ================= AREA UTAMA (KANAN) ================= -->
  <main id="mainContent" class="flex-1 flex flex-col min-w-0 bg-[#F8FAFC] min-h-screen lg:ml-[260px]">
    
    <!-- HEADER ATAS -->
    <header class="h-[72px] bg-white border-b border-slate-100 flex items-center justify-between px-8 z-30 sticky top-0 flex-shrink-0">
      <div class="flex items-center gap-4">
        <button id="sidebarToggleBtn" class="text-slate-500 hover:text-[#10B981] hover:bg-slate-50 transition p-2 rounded-lg focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
          </svg>
        </button>

        <div class="hidden sm:flex items-center text-[13px] font-bold text-slate-400">
          <a href="{{ route('admin.dashboard') }}" class="hover:text-[#10B981] transition">Portal Admin</a>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 mx-2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
          </svg>
          <a href="{{ url('/admin/mission-management') }}" class="hover:text-[#10B981] transition">Mission Management</a>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 mx-2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
          </svg>
          <span class="text-[#10B981]">Tambah Misi</span>
        </div>
      </div>

      <div class="flex items-center gap-6">
        <button class="relative text-slate-400 hover:text-slate-600 transition">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
          <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 border-2 border-white rounded-full"></span>
        </button>

        <div class="h-6 w-px bg-slate-200"></div>

        <div class="relative">
          <button id="profileDropdownBtn" class="flex items-center gap-3 cursor-pointer p-1.5 pr-3 border border-slate-100 rounded-full hover:bg-slate-50 transition focus:outline-none">
            <div class="relative flex-shrink-0"><div class="w-8 h-8 rounded-full bg-[#10B981] text-white font-bold flex items-center justify-center text-[12px] shadow-sm overflow-hidden">@if ($adminPhoto)<img src="{{ $adminPhoto }}" alt="Foto {{ $admin->name }}" class="w-full h-full object-cover">@else{{ $adminInitials }}@endif</div>@if ($admin->no_tlp)<span class="absolute -bottom-1.5 -right-1.5 bg-[#10B981] rounded-full w-3.5 h-3.5 flex items-center justify-center border-2 border-white" title="Nomor telepon sudah diisi"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-2 h-2 text-white"><path fill-rule="evenodd" d="M19.916 4.626a.75.75 0 01.208 1.04l-9 13.5a.75.75 0 01-1.154.114l-6-6a.75.75 0 011.06-1.06l5.353 5.353 8.493-12.739a.75.75 0 011.04-.208z" clip-rule="evenodd" /></svg></span>@endif</div>
            <span class="text-[13px] font-bold text-[#1E293B] hidden sm:block truncate max-w-[150px]" title="{{ $admin->name }}">{{ $admin->name }}</span>
            <svg id="profileChevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 text-slate-400 hidden sm:block transition-transform duration-200"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
          </button>

          <div id="profileDropdownMenu" class="absolute right-0 mt-3 w-[270px] bg-white border border-slate-100 rounded-[20px] shadow-[0_10px_40px_-10px_rgba(0,0,0,0.08)] opacity-0 invisible transform scale-95 transition-all duration-200 z-50 overflow-hidden origin-top-right">
            <div class="p-4 bg-white border-b border-slate-50 flex items-center gap-3">
              <div class="w-11 h-11 rounded-full bg-[#10B981] text-white font-bold flex items-center justify-center text-sm flex-shrink-0 overflow-hidden">@if ($adminPhoto)<img src="{{ $adminPhoto }}" alt="Foto {{ $admin->name }}" class="w-full h-full object-cover">@else{{ $adminInitials }}@endif</div>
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

    <!-- KONTEN UTAMA: TAMBAH MISI -->
    <div class="p-8 mb-10 flex-1">
      <div class="max-w-[1000px] mx-auto flex flex-col">
        
        <div class="mb-6">
          <a href="{{ url('/admin/mission-management') }}" class="inline-flex items-center gap-2 text-[13.5px] font-bold text-slate-500 hover:text-[#10B981] transition mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Mission Management
          </a>
          <h1 class="text-[28px] font-extrabold text-[#0F172A] tracking-tight mb-1">Tambah Misi</h1>
          <p class="text-slate-500 text-[13.5px]">Kelola misi pembiasaan baik dan aktivitas harian anak untuk cerita yang sudah dipublikasikan.</p>
        </div>

        <form id="addMissionForm" action="{{ route('admin.missions.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
          @csrf

          @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-[12px] p-4 text-red-700" role="alert">
              <p class="text-[13px] font-bold mb-2">Data belum berhasil disimpan. Periksa kembali:</p>
              <ul class="list-disc pl-5 text-[12.5px] space-y-1">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          
          <!-- CARD 1: Informasi Cerita -->
          <div class="bg-white border border-slate-100 rounded-[24px] shadow-sm p-8">
            <div class="flex items-center justify-between mb-6">
              <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6 text-[#10B981]">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                <h2 class="text-[18px] font-extrabold text-[#0F172A]">Informasi Cerita</h2>
              </div>
              <span class="px-3 py-1 bg-emerald-50 text-[#10B981] text-[11px] font-bold rounded-md">Wajib Diisi</span>
            </div>

            <!-- Single Column Layout -->
            <div class="max-w-2xl">
              <label class="block text-[13.5px] font-bold text-[#0F172A] mb-2">
                Pilih Kategori/Cerita <span class="text-red-500">*</span>
              </label>
              <div class="relative">
                <select
                  id="storySelect"
                  name="story_id"
                  class="w-full bg-slate-50 border border-slate-200 rounded-[12px] px-4 py-3.5 text-[13.5px] font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#10B981]/20 focus:border-[#10B981] focus:bg-white appearance-none transition cursor-pointer"
                  required
                >
                  <option value="" disabled @selected(old('story_id') === null)>
                    Pilih cerita yang sudah ada...
                  </option>

                  @forelse ($stories as $story)
                    <option
                      value="{{ $story->story_id }}"
                      @selected(old('story_id') == $story->story_id)
                    >
                      {{ $story->title }}
                    </option>
                  @empty
                    <option value="" disabled>
                      Belum ada cerita yang berstatus Published.
                    </option>
                  @endforelse
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-500">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                </div>
              </div>
              <p class="text-[12px] font-medium text-slate-400 mt-2.5">
                Pilih materi cerita yang sebelumnya telah dipublikasikan melalui menu <strong>Story Management</strong>.
              </p>
            </div>
          </div>

          <!-- CARD 2: Daftar Misi Pembiasaan -->
          <div class="bg-white border border-slate-100 rounded-[24px] shadow-sm p-8">
            <div class="flex items-center gap-3 mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-[#10B981]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <h2 class="text-[18px] font-extrabold text-[#0F172A]">Daftar Misi Pembiasaan</h2>
            </div>

            <!-- List Header -->
            <div class="bg-slate-50 border-b border-slate-200 rounded-t-[12px] px-6 py-3 flex items-center justify-between text-[12.5px] font-bold text-slate-500">
              <div class="flex items-center gap-4 w-full">
                <span class="w-8 text-center sm:text-left shrink-0">No</span>
                <span>Detail Misi (Ilustrasi & Teks)</span>
              </div>
              <span class="w-10 text-center shrink-0">Aksi</span>
            </div>

            <!-- List Items Container -->
            <div id="missionListContainer" class="flex flex-col">
              
              <!-- ITEM 1 -->
              <div class="mission-item px-6 py-6 flex flex-col sm:flex-row items-start gap-5 hover:bg-slate-50/50 transition border-b border-slate-100 last:border-0 rounded-b-[12px]">
                
                <!-- Nomor & Drag Icon -->
                <div class="flex items-center gap-3 mt-3 w-8 shrink-0 sm:flex-col sm:mt-1">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-slate-300 cursor-grab active:cursor-grabbing"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5zM8.25 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM8.25 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM8.25 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z" /></svg>
                  <span class="mission-number text-[16px] font-extrabold text-[#0F172A]">1</span>
                </div>

                <!-- Input Ilustrasi & Teks -->
                <div class="flex-1 flex flex-col sm:flex-row gap-5 w-full">
                  
                  <!-- Upload Ilustrasi Khusus Misi -->
                  <div class="w-full sm:w-[140px] shrink-0">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Ilustrasi Misi</label>
                    <div class="mission-upload-area relative w-full h-[100px] overflow-hidden bg-white border-2 border-dashed border-slate-300 rounded-[12px] flex flex-col items-center justify-center text-slate-400 hover:bg-emerald-50/30 hover:border-[#10B981] hover:text-[#10B981] transition cursor-pointer shadow-sm">
                      <input type="file" name="missions[0][illustration]" class="absolute inset-0 z-20 w-full h-full opacity-0 cursor-pointer" accept=".jpg,.jpeg,.png,image/jpeg,image/png" aria-label="Upload ilustrasi misi">
                      <img data-upload-preview src="" alt="Preview ilustrasi misi" class="hidden absolute inset-0 z-0 w-full h-full object-cover rounded-[10px]">
                      <div data-upload-placeholder class="relative z-10 pointer-events-none flex flex-col items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mb-1">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        <span class="text-[9.5px] font-bold">Upload</span>
                      </div>
                      <span data-upload-selected class="hidden absolute bottom-1 left-1 right-1 z-10 pointer-events-none rounded bg-slate-900/60 px-1 py-0.5 text-center text-[8px] font-bold text-white">Ganti gambar</span>
                    </div>
                  </div>

                  <!-- Teks/Pertanyaan Misi -->
                  <div class="flex-1 flex flex-col">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Teks Misi</label>
                    <textarea name="missions[0][mission_text]" rows="3" class="w-full h-[100px] bg-[#F8FAFC] border border-slate-200 rounded-[12px] px-4 py-3 text-[13.5px] font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#10B981]/20 focus:border-[#10B981] resize-none shadow-sm transition" placeholder="Contoh: Sudahkah mencium ibumu hari ini?" required></textarea>
                  </div>

                </div>
                
                <!-- Tombol Hapus -->
                <button type="button" onclick="removeMission(this)" class="mt-6 sm:mt-1 w-10 h-10 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-[10px] transition shrink-0" title="Hapus Misi">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                </button>

              </div>
            </div>

            <!-- Tombol Tambah Misi -->
            <button type="button" id="addMissionBtn" class="w-full mt-4 py-3.5 border-2 border-dashed border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-200 hover:text-[#10B981] rounded-[12px] text-slate-600 text-[13.5px] font-bold flex items-center justify-center gap-2 transition-all">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
              </svg>
              Tambah Misi
            </button>

            <!-- Alert Info Hadiah Bintang -->
            <div class="bg-slate-50 border border-slate-200 rounded-[12px] p-4 flex items-start gap-4 mt-6 shadow-sm">
              <div class="w-7 h-7 rounded-full bg-[#10B981] text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                </svg>
              </div>
              <div>
                <h4 class="text-[13px] font-extrabold text-[#1E293B]">Format Hadiah Bintang Otomatis</h4>
                <p class="text-[12.5px] text-slate-500 mt-1">Setiap misi yang diselesaikan anak akan otomatis memberikan 2 Bintang kebaikan dan tercatat di Habit Tracker orang tua.</p>
              </div>
            </div>

          </div>

          <!-- Action Buttons -->
          <div class="flex items-center justify-between mt-2">
            <a href="{{ url('/admin/mission-management') }}" class="px-6 py-2.5 border border-slate-200 hover:border-[#10B981] bg-white text-slate-600 hover:text-[#10B981] hover:bg-emerald-50/20 rounded-[12px] text-[13.5px] font-bold transition shadow-sm">
              Batal
            </a>
            <button type="button" onclick="openSaveModal()" class="px-6 py-2.5 bg-[#10B981] hover:bg-[#059669] text-white rounded-[12px] text-[13.5px] font-bold shadow-sm transition">
              Simpan Misi
            </button>
          </div>

        </form>

      </div>
    </div>
  </main>

  <!-- ================= POPUP KONFIRMASI KELUAR (LOGOUT) ================= -->
  <div id="logoutModal" class="fixed inset-0 z-[60] hidden">
    <div id="logoutBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>

    <div class="fixed inset-0 z-10 flex items-center justify-center p-4 sm:p-0">
      <div id="logoutContent" class="relative bg-white rounded-[24px] shadow-xl w-full max-w-sm transform scale-95 opacity-0 transition-all duration-300 flex flex-col p-8 text-center">
        
        <div class="w-16 h-16 rounded-full bg-red-50 text-red-500 flex items-center justify-center mx-auto mb-5 border-[4px] border-red-100/50">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-8 h-8 ml-1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
          </svg>
        </div>

        <h3 class="text-[20px] font-extrabold text-[#0F172A] tracking-tight mb-2">Keluar Akun?</h3>
        <p class="text-[13.5px] text-slate-500 font-medium mb-8 leading-relaxed">
          Apakah Anda yakin ingin keluar dari Admin Panel? Anda harus masuk kembali untuk mengakses sistem.
        </p>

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

  <!-- ================= POPUP KONFIRMASI SIMPAN ================= -->
  <div id="saveModal" class="fixed inset-0 z-50 hidden">
    <div id="saveBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>

    <div class="fixed inset-0 z-10 flex items-center justify-center p-4 sm:p-0">
      <div id="saveContent" class="relative bg-white rounded-[24px] shadow-xl w-full max-w-sm transform scale-95 opacity-0 transition-all duration-300 flex flex-col p-8 text-center">
        
        <div class="w-16 h-16 rounded-full bg-emerald-50 text-[#10B981] flex items-center justify-center mx-auto mb-5 border-[4px] border-emerald-100/50">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-8 h-8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>

        <h3 class="text-[20px] font-extrabold text-[#0F172A] tracking-tight mb-2">Simpan Misi?</h3>
        <p class="text-[13.5px] text-slate-500 font-medium mb-8 leading-relaxed">
          Apakah Anda yakin data misi sudah benar dan ingin menyimpannya ke dalam sistem?
        </p>

        <div class="flex items-center justify-center gap-3">
          <button type="button" onclick="closeSaveModal()" class="flex-1 px-5 py-3 rounded-[12px] border border-slate-200 text-slate-600 text-[13.5px] font-bold hover:bg-slate-50 hover:text-[#0F172A] transition shadow-sm">
            Batal
          </button>
          <button type="button" onclick="confirmSave()" class="flex-1 px-5 py-3 rounded-[12px] bg-[#10B981] hover:bg-[#059669] text-white text-[13.5px] font-bold transition shadow-sm shadow-emerald-500/20">
            Ya, Simpan
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ================= SCRIPT JAVASCRIPT ================= -->
  <script>
    // --- Script Modal Simpan Misi ---
    function openSaveModal() {
      const form = document.getElementById('addMissionForm');
      if (!form.checkValidity()) {
        form.reportValidity();
        return; 
      }
      const modal = document.getElementById('saveModal');
      const backdrop = document.getElementById('saveBackdrop');
      const content = document.getElementById('saveContent');
      
      modal.classList.remove('hidden');
      setTimeout(() => {
        backdrop.classList.remove('opacity-0');
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
      }, 10);
    }

    function closeSaveModal() {
      const modal = document.getElementById('saveModal');
      const backdrop = document.getElementById('saveBackdrop');
      const content = document.getElementById('saveContent');
      
      backdrop.classList.add('opacity-0');
      content.classList.remove('scale-100', 'opacity-100');
      content.classList.add('scale-95', 'opacity-0');
      
      setTimeout(() => {
        modal.classList.add('hidden');
      }, 300);
    }

    function confirmSave() {
      const form = document.getElementById('addMissionForm');

      if (!form) {
        return;
      }

      // Kirim form ke route POST setelah pengguna menyetujui modal.
      form.requestSubmit();
    }

    // --- PREVIEW ILUSTRASI DAN DRAG-AND-DROP ---
    const missionListContainer = document.getElementById('missionListContainer');
    const maxIllustrationSize = 2 * 1024 * 1024; // 2 MB, sama dengan validasi Laravel.
    const allowedIllustrationTypes = ['image/jpeg', 'image/png'];

    function clearIllustrationPreview(fileInput) {
      const uploadArea = fileInput.closest('.mission-upload-area');
      if (!uploadArea) return;

      const preview = uploadArea.querySelector('[data-upload-preview]');
      const placeholder = uploadArea.querySelector('[data-upload-placeholder]');
      const selectedHint = uploadArea.querySelector('[data-upload-selected]');

      if (preview && preview.dataset.objectUrl) {
        URL.revokeObjectURL(preview.dataset.objectUrl);
        delete preview.dataset.objectUrl;
      }

      if (preview) {
        preview.removeAttribute('src');
        preview.classList.add('hidden');
      }
      if (placeholder) placeholder.classList.remove('hidden');
      if (selectedHint) selectedHint.classList.add('hidden');
    }

    function showIllustrationPreview(fileInput) {
      const file = fileInput.files && fileInput.files[0];
      if (!file) {
        clearIllustrationPreview(fileInput);
        return;
      }

      const fileExtensionAllowed = /\.(jpe?g|png)$/i.test(file.name);
      const typeAllowed = allowedIllustrationTypes.includes(file.type) || (file.type === '' && fileExtensionAllowed);

      if (!typeAllowed) {
        fileInput.value = '';
        clearIllustrationPreview(fileInput);
        alert('Format ilustrasi harus JPG, JPEG, atau PNG.');
        return;
      }

      if (file.size > maxIllustrationSize) {
        fileInput.value = '';
        clearIllustrationPreview(fileInput);
        alert('Ukuran ilustrasi maksimal 2 MB.');
        return;
      }

      const uploadArea = fileInput.closest('.mission-upload-area');
      if (!uploadArea) return;

      const preview = uploadArea.querySelector('[data-upload-preview]');
      const placeholder = uploadArea.querySelector('[data-upload-placeholder]');
      const selectedHint = uploadArea.querySelector('[data-upload-selected]');
      if (!preview) return;

      if (preview.dataset.objectUrl) {
        URL.revokeObjectURL(preview.dataset.objectUrl);
      }

      const objectUrl = URL.createObjectURL(file);
      preview.src = objectUrl;
      preview.dataset.objectUrl = objectUrl;
      preview.classList.remove('hidden');
      if (placeholder) placeholder.classList.add('hidden');
      if (selectedHint) selectedHint.classList.remove('hidden');
    }

    if (missionListContainer) {
      missionListContainer.addEventListener('change', (event) => {
        const fileInput = event.target.closest('input[type="file"]');
        if (fileInput) showIllustrationPreview(fileInput);
      });

      missionListContainer.addEventListener('dragenter', (event) => {
        const uploadArea = event.target.closest('.mission-upload-area');
        if (!uploadArea) return;
        event.preventDefault();
        uploadArea.classList.add('border-[#10B981]', 'bg-emerald-50/30');
      });

      missionListContainer.addEventListener('dragover', (event) => {
        const uploadArea = event.target.closest('.mission-upload-area');
        if (!uploadArea) return;
        event.preventDefault();
        if (event.dataTransfer) event.dataTransfer.dropEffect = 'copy';
        uploadArea.classList.add('border-[#10B981]', 'bg-emerald-50/30');
      });

      missionListContainer.addEventListener('dragleave', (event) => {
        const uploadArea = event.target.closest('.mission-upload-area');
        if (!uploadArea) return;
        if (event.relatedTarget && uploadArea.contains(event.relatedTarget)) return;
        uploadArea.classList.remove('border-[#10B981]', 'bg-emerald-50/30');
      });

      missionListContainer.addEventListener('drop', (event) => {
        const uploadArea = event.target.closest('.mission-upload-area');
        if (!uploadArea) return;
        event.preventDefault();
        uploadArea.classList.remove('border-[#10B981]', 'bg-emerald-50/30');

        const fileInput = uploadArea.querySelector('input[type="file"]');
        const droppedFile = event.dataTransfer && event.dataTransfer.files
          ? event.dataTransfer.files[0]
          : null;

        if (!fileInput || !droppedFile) return;

        const transfer = new DataTransfer();
        transfer.items.add(droppedFile);
        fileInput.files = transfer.files;
        fileInput.dispatchEvent(new Event('change', { bubbles: true }));
      });
    }

    // --- SCRIPT TAMBAH & HAPUS MISI DINAMIS ---
    const addMissionBtn = document.getElementById('addMissionBtn');

    if (addMissionBtn && missionListContainer) {
      addMissionBtn.addEventListener('click', () => {
        const newItem = document.createElement('div');
        newItem.className = 'mission-item px-6 py-6 flex flex-col sm:flex-row items-start gap-5 hover:bg-slate-50/50 transition border-b border-slate-100 last:border-0 rounded-b-[12px]'; 
        
        newItem.innerHTML = `
          <!-- Nomor & Drag Icon -->
          <div class="flex items-center gap-3 mt-3 w-8 shrink-0 sm:flex-col sm:mt-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-slate-300 cursor-grab active:cursor-grabbing"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5zM8.25 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM8.25 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM8.25 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z" /></svg>
            <span class="mission-number text-[16px] font-extrabold text-[#0F172A]"></span>
          </div>

          <!-- Input Ilustrasi & Teks -->
          <div class="flex-1 flex flex-col sm:flex-row gap-5 w-full">
            <!-- Upload Ilustrasi -->
            <div class="w-full sm:w-[140px] shrink-0">
              <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Ilustrasi Misi</label>
              <div class="mission-upload-area relative w-full h-[100px] overflow-hidden bg-white border-2 border-dashed border-slate-300 rounded-[12px] flex flex-col items-center justify-center text-slate-400 hover:bg-emerald-50/30 hover:border-[#10B981] hover:text-[#10B981] transition cursor-pointer shadow-sm">
                <input type="file" class="absolute inset-0 z-20 w-full h-full opacity-0 cursor-pointer" accept=".jpg,.jpeg,.png,image/jpeg,image/png" aria-label="Upload ilustrasi misi">
                <img data-upload-preview src="" alt="Preview ilustrasi misi" class="hidden absolute inset-0 z-0 w-full h-full object-cover rounded-[10px]">
                <div data-upload-placeholder class="relative z-10 pointer-events-none flex flex-col items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mb-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                  </svg>
                  <span class="text-[9.5px] font-bold">Upload</span>
                </div>
                <span data-upload-selected class="hidden absolute bottom-1 left-1 right-1 z-10 pointer-events-none rounded bg-slate-900/60 px-1 py-0.5 text-center text-[8px] font-bold text-white">Ganti gambar</span>
              </div>
            </div>

            <!-- Teks Misi -->
            <div class="flex-1 flex flex-col">
              <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Teks Misi</label>
              <textarea rows="3" class="w-full h-[100px] bg-[#F8FAFC] border border-slate-200 rounded-[12px] px-4 py-3 text-[13.5px] font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#10B981]/20 focus:border-[#10B981] resize-none shadow-sm transition" placeholder="Contoh: Sudahkah mencium ibumu hari ini?" required></textarea>
            </div>
          </div>
          
          <!-- Tombol Hapus -->
          <button type="button" onclick="removeMission(this)" class="mt-6 sm:mt-1 w-10 h-10 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-[10px] transition shrink-0" title="Hapus Misi">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
          </button>
        `;
        
        missionListContainer.appendChild(newItem);
        updateMissionNumbers();
      });
    }

    function removeMission(btn) {
      const item = btn.closest('.mission-item');
      const allItems = document.querySelectorAll('#missionListContainer .mission-item');

      // Minimal harus ada satu misi di dalam form.
      if (allItems.length <= 1) {
        alert('Minimal harus ada satu misi.');
        return;
      }

      if (item) {
        item.remove();
        updateMissionNumbers();
      }
    }

    function updateMissionNumbers() {
      const items = document.querySelectorAll('#missionListContainer .mission-item');

      items.forEach((item, index) => {
        const number = item.querySelector('.mission-number');
        const textarea = item.querySelector('textarea');
        const fileInput = item.querySelector('input[type="file"]');

        if (number) {
          number.textContent = index + 1;
        }

        // Nama field dibuat berurutan agar sesuai dengan format validasi Laravel.
        if (textarea) {
          textarea.name = `missions[${index}][mission_text]`;
        }

        if (fileInput) {
          fileInput.name = `missions[${index}][illustration]`;
        }
      });
    }

    // Pastikan field misi pertama juga memiliki indeks yang benar saat halaman dibuka.
    updateMissionNumbers();
  </script>
  <!-- Form logout Admin (POST + CSRF): dikirim oleh tombol "Ya, Keluar" lewat confirmLogout() -->
  <form id="adminLogoutForm" action="{{ route('admin.logout') }}" method="POST" class="hidden">@csrf</form>
</body>
</html>