<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pemulihan Sandi Admin - BaliHabit</title>
  <link href="{{ asset('assets/css/output.css') }}" rel="stylesheet">
</head>
{{--
  Lupa Sandi Admin (D-72), opened by AdminPasswordOtpController after "Lupa Sandi?" on
  Masuk Admin sent a code. $step: 2 = type the code, 3 = new password (12+ characters).
  The full email stays on the server; $maskedEmail shows 2 letters, random stars, domain.
  Same element ids as the parent page, so public/assets/js/lupa_sandi.js runs it too.
--}}
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased min-h-screen flex flex-col justify-between relative selection:bg-emerald-100 selection:text-[#10B981]">

  <!-- ================= HEADER ATAS ================= -->
  <header class="w-full py-5 px-8 bg-white border-b border-slate-100 flex items-center justify-between">
    <!-- Kiri: Logo & Admin Portal -->
    <a href="{{ url('/') }}" class="flex items-center gap-2.5 hover:opacity-80 transition">
      <div class="w-8 h-8 bg-emerald-50 rounded-full flex items-center justify-center border border-emerald-100 overflow-hidden p-0.5">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo BaliHabit" class="w-full h-full rounded-full object-cover" onerror="this.src='https://ui-avatars.com/api/?name=B+H&color=10B981&background=ecfdf5'"/>
      </div>
      <div class="flex flex-col">
        <span class="text-base font-extrabold tracking-tight text-[#0F172A] leading-none">Bali<span class="text-[#10B981]">Habit</span></span>
        <span class="text-[9px] font-bold text-slate-400 tracking-wider mt-0.5 uppercase">Admin Portal</span>
      </div>
    </a>
  </header>

  <!-- ================= TOMBOL KEMBALI (DI BAWAH NAVBAR, KIRI) ================= -->
  <div class="w-full px-8 pt-5 z-20 relative">
    <a href="{{ $backUrl }}" id="topBackBtn" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-[#10B981] transition cursor-pointer">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
      </svg>
      Kembali ke Masuk Admin
    </a>
  </div>

  <!-- ================= CONTAINER UTAMA KARTU TENGAH ADMIN ================= -->
  <main class="flex-1 w-full max-w-[480px] mx-auto bg-white border border-slate-100 rounded-[2.5rem] shadow-[0_10px_40px_-10px_rgba(0,0,0,0.06)] p-6 sm:p-10 my-10 flex flex-col justify-center relative">

    <div class="w-full max-w-sm mx-auto">

      @if (session('status'))
        <p class="bg-emerald-50 border border-emerald-100 text-[#10B981] text-xs font-bold rounded-xl px-4 py-3 mb-4">{{ session('status') }}</p>
      @endif

      @if ($step === 2)
      <!-- ================= MASUKKAN KODE OTP ================= -->
      <div id="step2" class="flex flex-col">
        <div class="flex flex-col items-center justify-center mb-6 text-center">
          <div class="w-14 h-14 bg-emerald-50 text-[#10B981] rounded-full flex items-center justify-center mx-auto mb-3 border border-emerald-100 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
            </svg>
          </div>
          <h1 class="text-2xl font-extrabold text-[#1E293B] tracking-tight mb-1">Verifikasi OTP Admin</h1>
          <p class="text-[13px] text-slate-500 font-medium px-2 leading-relaxed">
            {{-- The email was typed by hand, so the page never confirms that it is an admin account --}}
            Jika email ini terdaftar sebagai admin, kode OTP telah dikirim ke
            <span id="sentEmailTarget" class="font-bold text-[#1E293B]">{{ $maskedEmail }}</span>.
            Masukkan 6 digit kodenya di bawah.
          </p>
        </div>

        <div class="bg-amber-50 border border-amber-200/60 rounded-2xl p-3.5 mb-5 flex items-start gap-3">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
          </svg>
          <p class="text-[11.5px] text-amber-800 font-medium leading-normal">
            Demi keamanan panel, kode OTP pemulihan admin hanya berlaku selama <span class="font-bold">10 menit</span>.
          </p>
        </div>

        <form id="otpForm" action="{{ route('admin.password.otp.verify') }}" method="POST" novalidate>
          @csrf
          {{-- the 6 boxes are joined into this field when the form is sent --}}
          <input type="hidden" name="otp" id="otpValue">
          <div class="flex justify-between gap-2 mb-6">
            @for ($i = 1; $i <= 6; $i++)
              <input type="text" inputmode="numeric" @if ($i === 1) autocomplete="one-time-code" @else autocomplete="off" @endif aria-label="Angka ke-{{ $i }} kode OTP" class="otp-input w-12 h-12 text-center text-lg font-bold bg-slate-50 border border-slate-200 rounded-xl focus:border-[#10B981] focus:bg-white outline-none transition" />
            @endfor
          </div>
          <p id="err-otp" class="error-msg {{ $errors->has('otp') ? '' : 'hidden' }} text-red-500 text-[10px] text-center mb-4 font-medium">{{ $errors->first('otp') }}</p>

          <button type="submit" class="w-full bg-[#10B981] text-white font-bold py-3.5 rounded-xl hover:bg-[#059669] transition shadow-sm text-sm cursor-pointer mb-4">
            Verifikasi Kode
          </button>
        </form>

        <!-- Kirim Ulang OTP dengan Timer (the server also waits 60 seconds) -->
        <div class="text-center">
          <p class="text-xs text-slate-500 mb-1">
            Belum menerima kode? Periksa folder spam, atau pastikan email yang Anda ketik di halaman Masuk Admin sudah benar.
          </p>
          <form id="resendForm" action="{{ route('admin.password.otp.send') }}" method="POST">
            @csrf
            <input type="hidden" name="resend" value="1">
            <button type="submit" id="resendOtpBtn" data-wait="{{ $resendWait }}" class="text-xs font-bold text-[#10B981] hover:underline cursor-pointer transition">
              Kirim Ulang OTP
            </button>
          </form>
        </div>
      </div>
      @else
      <!-- ================= BUAT KATA SANDI BARU ================= -->
      <div id="step3" class="flex flex-col">
        <div class="flex flex-col items-center justify-center mb-6 text-center">
          <div class="w-14 h-14 bg-emerald-50 text-[#10B981] rounded-full flex items-center justify-center mx-auto mb-3 border border-emerald-100 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
            </svg>
          </div>
          <h2 class="text-2xl font-extrabold text-[#1E293B] tracking-tight mb-1">Sandi Baru Admin</h2>
          <p class="text-[13px] text-slate-500 font-medium px-2 leading-relaxed">
            Kode benar. Buat kata sandi baru minimal <span class="font-bold text-[#1E293B]">12 karakter</span> untuk akses panel administrator.
          </p>
        </div>

        {{-- data-min-length: lupa_sandi.js checks 12 characters here (admins, D-53) --}}
        <form id="newPasswordForm" action="{{ route('admin.password.otp.reset') }}" method="POST" novalidate data-min-length="12">
          @csrf
          @method('PUT')
          <!-- Password Baru -->
          <div class="mb-4">
            <label class="block text-[11px] font-bold text-[#1E293B] mb-1">Kata Sandi Baru</label>
            <div class="flex items-center justify-between bg-slate-50 rounded-xl px-3.5 py-2.5 border border-slate-200 focus-within:border-[#10B981] focus-within:bg-white transition">
              <div class="flex items-center w-full">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-slate-400 flex-shrink-0">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
                <input type="password" id="newPass" name="password" autocomplete="new-password" placeholder="••••••••" class="bg-transparent w-full outline-none text-xs md:text-sm text-[#1E293B] ml-2.5 tracking-widest placeholder:text-slate-400 pr-2">
              </div>
              <button type="button" id="toggleNewPass" class="text-slate-400 hover:text-[#10B981] transition focus:outline-none flex-shrink-0 cursor-pointer">
                <svg id="eyeIconNew" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Konfirmasi Password Baru -->
          <div class="mb-5">
            <label class="block text-[11px] font-bold text-[#1E293B] mb-1">Konfirmasi Kata Sandi Baru</label>
            <div class="flex items-center justify-between bg-slate-50 rounded-xl px-3.5 py-2.5 border border-slate-200 focus-within:border-[#10B981] focus-within:bg-white transition">
              <div class="flex items-center w-full">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-slate-400 flex-shrink-0">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
                <input type="password" id="confirmPass" name="password_confirmation" autocomplete="new-password" placeholder="••••••••" class="bg-transparent w-full outline-none text-xs md:text-sm text-[#1E293B] ml-2.5 tracking-widest placeholder:text-slate-400 pr-2">
              </div>
              <button type="button" id="toggleConfirmPass" class="text-slate-400 hover:text-[#10B981] transition focus:outline-none flex-shrink-0 cursor-pointer">
                <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </button>
            </div>
            <p id="err-pass" class="error-msg {{ $errors->has('password') ? '' : 'hidden' }} text-red-500 text-[10px] mt-1 font-medium">{{ $errors->first('password') }}</p>
          </div>

          <button type="submit" class="w-full bg-[#10B981] text-white font-bold py-3.5 rounded-xl hover:bg-[#059669] transition shadow-sm text-sm cursor-pointer">
            Simpan Kata Sandi Admin
          </button>
        </form>
      </div>
      @endif

    </div>

  </main>

  <!-- ================= FOOTER BAWAH ================= -->
  <footer class="w-full py-6 px-8 bg-white border-t border-slate-100 flex items-center justify-center text-[13px] text-slate-500">
    <p>© 2026 <strong>BaliHabit</strong></p>
  </footer>

  <script src="{{ asset('assets/js/lupa_sandi.js') }}"></script>
</body>
</html>
