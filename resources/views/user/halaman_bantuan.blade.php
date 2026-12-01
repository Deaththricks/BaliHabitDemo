<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bantuan Ayah & Bunda - BaliHabit</title>
  <link href="{{ asset('assets/css/output.css') }}" rel="stylesheet">
</head>
<body class="bg-[#F8F7F4] text-[#1F2937] min-h-screen flex flex-col justify-between selection:bg-emerald-100 selection:text-emerald-800">

  <!-- ================= NAVBAR / HEADER ================= -->
  <header class="w-full py-5 px-6 sm:px-8 bg-white border-b border-slate-100 flex items-center sticky top-0 z-50">
    <!-- Kiri: Logo & Label -->
    <a href="{{ url('/dashboard') }}" class="flex items-center gap-2.5 hover:opacity-80 transition">
      <div class="w-8 h-8 bg-emerald-50 rounded-full flex items-center justify-center border border-emerald-100 overflow-hidden p-0.5">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo BaliHabit" class="w-full h-full rounded-full object-cover" onerror="this.src='https://ui-avatars.com/api/?name=B+H&color=10B981&background=ecfdf5'"/>
      </div>
      <div class="flex flex-col">
        <span class="text-base font-extrabold tracking-tight text-[#0F172A] leading-none">Bali<span class="text-[#10B981]">Habit</span></span>
        <span class="text-[9px] font-bold text-slate-400 tracking-wider mt-0.5 uppercase">Pusat Bantuan</span>
      </div>
    </a>
  </header>

  <!-- ================= TOMBOL KEMBALI KIRI ATAS ================= -->
  <div class="w-full px-6 sm:px-8 pt-6 md:pt-8">
    <a href="javascript:history.back()" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-[#10B981] transition cursor-pointer w-fit">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
      </svg>
      Kembali
    </a>
  </div>

  <!-- ================= KONTEN UTAMA ================= -->
  <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 pb-10 pt-4 md:pb-14 md:pt-6">
    
    <!-- Bagian Judul Utama -->
    <div class="text-center max-w-2xl mx-auto mb-10">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 text-[#10B981] text-xs font-bold mb-3 border border-emerald-100 shadow-sm">
        🌿 Pusat Bantuan & Layanan Orang Tua
      </div>
      <h1 class="text-3xl sm:text-4xl font-extrabold text-[#1F2937] tracking-tight mb-3">
        Bantuan Ayah & Bunda
      </h1>
      <p class="text-sm sm:text-base text-slate-500 leading-relaxed font-medium">
        Temukan jawaban cepat seputar panduan aplikasi, pengelolaan misi anak, dan kebiasaan baik, atau kirimkan pertanyaan khusus Anda kepada tim kami.
      </p>
    </div>

    <!-- ================= BAGIAN 1: PERTANYAAN TEMPLATE (FAQ ACCORDION) ================= -->
    <section class="mb-12">
      <h2 class="text-xl font-extrabold text-[#1F2937] mb-5 flex items-center gap-2">
        <span class="w-2 h-6 bg-[#10B981] rounded-full inline-block"></span>
        Pertanyaan yang Sering Diajukan (FAQ)
      </h2>

      <div class="space-y-3">
        
        <!-- FAQ Item 1 -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden transition">
          <button onclick="toggleFaq(1)" class="w-full flex items-center justify-between p-5 text-left font-bold text-sm sm:text-base text-[#1F2937] hover:text-[#10B981] transition cursor-pointer">
            <span>Bagaimana cara memantau progress belajar anak?</span>
            <svg id="faqIcon1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-400 transition-transform duration-200">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
          </button>
          <div id="faqContent1" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-gray-50 pt-3">
            Buka menu <strong class="text-[#1F2937]">Profil Anak</strong>, lalu tekan <strong class="text-[#1F2937]">Lihat Progress</strong> pada kartu anak. Di halaman <strong class="text-[#1F2937]">Progress Anak</strong>, Ayah & Bunda dapat melihat jumlah cerita yang selesai dibaca, misi yang selesai, total bintang, dan lencana yang sudah diperoleh, untuk hari ini, minggu ini, atau keseluruhan. Aktivitas terbaru anak juga tampil di <strong class="text-[#1F2937]">Beranda Orang Tua</strong>.
          </div>
        </div>

        <!-- FAQ Item 2 -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden transition">
          <button onclick="toggleFaq(2)" class="w-full flex items-center justify-between p-5 text-left font-bold text-sm sm:text-base text-[#1F2937] hover:text-[#10B981] transition cursor-pointer">
            <span>Apakah anak perlu akun dan kata sandi sendiri?</span>
            <svg id="faqIcon2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-400 transition-transform duration-200">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
          </button>
          <div id="faqContent2" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-gray-50 pt-3">
            Tidak perlu. Anak belajar bersama melalui akun Ayah & Bunda, jadi anak tidak memiliki kata sandi sendiri. Tambahkan profil anak di menu <strong class="text-[#1F2937]">Profil Anak</strong> &rarr; <strong class="text-[#1F2937]">+ Tambah Anak</strong>, lalu tekan <strong class="text-[#1F2937]">Belajar Bersama</strong> untuk mulai. Jika Ayah & Bunda lupa kata sandi akun, ketik email akun di halaman Masuk lalu tekan <strong class="text-[#1F2937]">Lupa Sandi?</strong>, atau tekan <strong class="text-[#1F2937]">Lupa kata sandi saat ini?</strong> di halaman Ubah Sandi. Kode OTP akan dikirim ke email akun untuk membuat kata sandi baru. Jika tetap bermasalah, kirim pesan melalui formulir di bawah dengan kategori <strong class="text-[#1F2937]">Masalah Akun &amp; Masuk / Login</strong>.
          </div>
        </div>

        <!-- FAQ Item 3 -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden transition">
          <button onclick="toggleFaq(3)" class="w-full flex items-center justify-between p-5 text-left font-bold text-sm sm:text-base text-[#1F2937] hover:text-[#10B981] transition cursor-pointer">
            <span>Bagaimana sistem penilaian atau reward lencana diberikan?</span>
            <svg id="faqIcon3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-400 transition-transform duration-200">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
          </button>
          <div id="faqContent3" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-gray-50 pt-3">
            Anak mendapat <strong class="text-[#1F2937]">2 bintang</strong> untuk setiap misi yang ditandai <strong class="text-[#1F2937]">Sudah!</strong>. Untuk setiap cerita, hanya percobaan terbaik yang dihitung: mengulang dengan hasil lebih baik menambah selisihnya, sedangkan hasil yang lebih rendah tidak mengurangi bintang. <strong class="text-[#1F2937]">Lencana</strong> diberikan otomatis begitu total bintang anak mencapai jumlah minimal lencana tersebut, lalu tampil di Progress Anak dan Rekap Cerita. Jawaban refleksi disimpan agar Ayah & Bunda bisa melihatnya, tetapi tidak menambah bintang.
          </div>
        </div>

        <!-- FAQ Item 4 -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden transition">
          <button onclick="toggleFaq(4)" class="w-full flex items-center justify-between p-5 text-left font-bold text-sm sm:text-base text-[#1F2937] hover:text-[#10B981] transition cursor-pointer">
            <span>Apakah cerita tradisional Bali di aplikasi aman untuk dibaca anak?</span>
            <svg id="faqIcon4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 text-slate-400 transition-transform duration-200">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
          </button>
          <div id="faqContent4" class="hidden px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-gray-50 pt-3">
            Sangat aman. Seluruh konten cerita fabel dan kearifan lokal Bali di BaliHabit telah dikurasi secara khusus untuk menanamkan nilai moral, etika, dan budi pekerti luhur bagi anak-anak.
          </div>
        </div>

      </div>
    </section>

    <!-- ================= BAGIAN 2: FORMULIR TULIS PERTANYAAN SENDIRI ================= -->
    <section id="formBantuan" class="bg-white rounded-[2rem] border border-gray-100 shadow-md p-6 sm:p-10 relative overflow-hidden">
      <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-50 rounded-full pointer-events-none blur-xl"></div>
      
      <div class="max-w-xl mb-6">
        <h2 class="text-xl font-extrabold text-[#1F2937] mb-2">Masih Punya Kendala Lain?</h2>
        <p class="text-xs sm:text-sm text-slate-500 font-medium">
          Silakan tulis pertanyaan atau kendala Ayah & Bunda pada form di bawah ini. Tim kami akan merespons melalui email secepatnya.
        </p>
      </div>

      {{-- Sent to HelpMessageController@store and saved in help_messages (D-50, D-51).
           Errors show as red text under the field; typed text is kept. --}}
      @if (session('help_sent'))
        <div id="successAlert" class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800 text-xs sm:text-sm font-semibold text-center" role="status">
          ✨ Terima kasih! Pesan Ayah & Bunda sudah kami terima. Tim BaliHabit akan membalas melalui email yang Ayah & Bunda tulis.
        </div>
      @endif

      <form id="helpForm" action="{{ route('help.store') }}" method="POST" novalidate class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Nama Lengkap (diisi dari akun, boleh diubah) -->
          <div>
            <label for="parentName" class="block text-[11px] font-bold text-[#1F2937] mb-1">Nama Ayah / Bunda</label>
            <input type="text" id="parentName" name="nama" value="{{ old('nama', auth()->user()->name) }}" maxlength="100" placeholder="Contoh: Ibu Lestari" class="w-full {{ $errors->has('nama') ? 'bg-red-50 border-red-200' : 'bg-[#F6F5F2] border-transparent' }} border rounded-xl px-4 py-3 text-xs sm:text-sm focus:border-[#10B981] focus:bg-white outline-none transition placeholder:text-slate-400">
            <p id="err-nama" class="text-xs text-red-500 mt-1 font-medium {{ $errors->has('nama') ? '' : 'hidden' }}">{{ $errors->first('nama') }}</p>
          </div>
          <!-- Email Kontak (diisi dari akun, boleh diubah) -->
          <div>
            <label for="parentEmail" class="block text-[11px] font-bold text-[#1F2937] mb-1">Email Aktif</label>
            <input type="email" id="parentEmail" name="email" value="{{ old('email', auth()->user()->email) }}" maxlength="150" placeholder="email@example.com" class="w-full {{ $errors->has('email') ? 'bg-red-50 border-red-200' : 'bg-[#F6F5F2] border-transparent' }} border rounded-xl px-4 py-3 text-xs sm:text-sm focus:border-[#10B981] focus:bg-white outline-none transition placeholder:text-slate-400">
            <p id="err-email" class="text-xs text-red-500 mt-1 font-medium {{ $errors->has('email') ? '' : 'hidden' }}">{{ $errors->first('email') }}</p>
          </div>
        </div>

        <!-- Kategori Kendala -->
        <div>
          <label for="helpCategory" class="block text-[11px] font-bold text-[#1F2937] mb-1">Kategori Kendala</label>
          <select id="helpCategory" name="kategori" class="w-full {{ $errors->has('kategori') ? 'bg-red-50 border-red-200' : 'bg-[#F6F5F2] border-transparent' }} border rounded-xl px-4 py-3 text-xs sm:text-sm focus:border-[#10B981] focus:bg-white outline-none transition cursor-pointer text-slate-700">
            @foreach (\App\Http\Controllers\HelpMessageController::CATEGORIES as $value => $label)
              <option value="{{ $value }}" @selected(old('kategori') === $value)>{{ $label }}</option>
            @endforeach
          </select>
          <p id="err-kategori" class="text-xs text-red-500 mt-1 font-medium {{ $errors->has('kategori') ? '' : 'hidden' }}">{{ $errors->first('kategori') }}</p>
        </div>

        <!-- Tulis Pesan / Pertanyaan Sendiri -->
        <div>
          <label for="parentMessage" class="block text-[11px] font-bold text-[#1F2937] mb-1">Tulis Pertanyaan / Pesan Anda</label>
          <textarea id="parentMessage" name="pesan" rows="4" maxlength="{{ \App\Http\Controllers\HelpMessageController::MAX_MESSAGE_LENGTH }}" placeholder="Jelaskan kendala atau pertanyaan yang Ayah & Bunda hadapi secara detail..." class="w-full {{ $errors->has('pesan') ? 'bg-red-50 border-red-200' : 'bg-[#F6F5F2] border-transparent' }} border rounded-xl p-4 text-xs sm:text-sm focus:border-[#10B981] focus:bg-white outline-none transition resize-none placeholder:text-slate-400">{{ old('pesan') }}</textarea>
          <p id="err-pesan" class="text-xs text-red-500 mt-1 font-medium {{ $errors->has('pesan') ? '' : 'hidden' }}">{{ $errors->first('pesan') }}</p>
        </div>

        <!-- Tombol Kirim -->
        <button type="submit" id="helpSubmit" class="w-full bg-[#10B981] text-white font-bold py-3.5 rounded-xl hover:bg-[#059669] transition shadow-sm text-sm cursor-pointer flex items-center justify-center gap-2 disabled:opacity-50">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
          </svg>
          Kirim Pesan Bantuan
        </button>
      </form>
    </section>

  </main>

  <!-- ================= FOOTER UTAMA (KONSISTEN) ================= -->
  <footer class="bg-slate-50 pt-10 pb-16 mt-auto border-t border-gray-100">
    <div class="max-w-md mx-auto px-4 text-center flex flex-col items-center gap-3">
      
      <!-- Baris 1: Nama Brand & Tahun -->
      <p class="text-[#1F2937] font-bold text-sm tracking-tight">
        BaliHabit <span class="text-slate-300 font-normal mx-1.5">•</span> <span class="font-semibold text-slate-500">© 2026</span>
      </p>
      
      <!-- Baris 2: Tautan Menu (Baris Pertama) -->
      <div class="flex flex-wrap justify-center items-center gap-2 text-xs font-bold text-[#10B981]">
        <a href="{{ route('privacy') }}" class="hover:underline transition">Kebijakan Privasi</a>
        <span class="text-slate-300">•</span>
        <a href="{{ route('terms') }}" class="hover:underline transition">Ketentuan Layanan</a>
      </div>


    </div>
  </footer>

  <!-- ================= SCRIPT INTERAKSI (FAQ & FORM SUBMIT) ================= -->
  <script>
    // Fungsi Dropdown Akordion FAQ Template
    function toggleFaq(id) {
      const content = document.getElementById(`faqContent${id}`);
      const icon = document.getElementById(`faqIcon${id}`);
      
      if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.classList.add('rotate-180');
      } else {
        content.classList.add('hidden');
        icon.classList.remove('rotate-180');
      }
    }

    // Kirim Pesan Bantuan (D-51): the form goes to the server (help_messages).
    // Before sending: red text under empty fields (no browser bubble); then the button
    // is switched off so a double tap sends only one message. The server checks again.
    (function () {
      const form = document.getElementById('helpForm');
      const button = document.getElementById('helpSubmit');
      const checks = [
        ['nama', 'Nama wajib diisi.'],
        ['email', 'Email wajib diisi.'],
        ['pesan', 'Pesan wajib diisi.'],
      ];

      function setError(name, message) {
        const slot = document.getElementById('err-' + name);
        if (!slot) return;
        slot.textContent = message;
        slot.classList.toggle('hidden', message === '');
      }

      form.addEventListener('submit', function (event) {
        let first = null;
        checks.forEach(([name, message]) => {
          const field = form.elements[name];
          const empty = field.value.trim() === '';
          setError(name, empty ? message : '');
          if (empty && !first) first = field;
        });
        const email = form.elements['email'];
        if (email.value.trim() !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
          setError('email', 'Format email tidak valid.');
          first = first || email;
        }
        if (first) {
          event.preventDefault();
          first.focus();
          return;
        }
        button.disabled = true;
      });

      // The red text goes away once the field is filled.
      form.addEventListener('input', function (event) {
        if (event.target.name && event.target.value.trim() !== '') setError(event.target.name, '');
      });
    })();
  </script>

</body>
</html>