<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kebijakan Privasi - BaliHabit</title>
  <link href="{{ asset('assets/css/output.css') }}" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800">

@include('user.partials.info_nav')

  <!-- ================= KONTEN UTAMA ================= -->
  {{-- Kebijakan Privasi: kept blank on purpose (D-57); the team will write the content later. --}}
  <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-12" style="min-height:50vh">
    <div class="text-center mb-8">
      <h1 class="text-3xl font-extrabold text-slate-900">Kebijakan Privasi</h1>
    </div>
    <div class="bg-white rounded-3xl shadow-sm border border-emerald-50 p-6 sm:p-10 text-center">
      <p class="text-sm text-slate-400 font-medium">Isi halaman ini sedang disiapkan.</p>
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
        @guest
        <span class="text-slate-300">•</span>
        <a href="{{ url('/admin/login') }}" class="hover:underline transition">Masuk sebagai Admin</a>
        @endguest
      </div>

    </div>
  </footer>

  @include('user.partials.info_menus')

  <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>