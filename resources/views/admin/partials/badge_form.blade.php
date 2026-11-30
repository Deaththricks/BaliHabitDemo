{{--
  Lencana form fields, shared by Tambah and Edit Lencana (D-39). $badge = the saved
  badge on Edit, null on Tambah. After a refused save the typed values come back
  (old()). Each field has one red-text slot (<p id="...Error">), filled by the server
  or by badge_form.js.
--}}
@php
  $nameValue = old('name', $badge->name ?? '');
  $descriptionValue = old('description', $badge->description ?? '');
  // A saved badge without an icon shows the star, so the form starts on the star too.
  $iconValue = old('icon', $badge ? \App\Support\BadgeIcons::key($badge->icon) : null);
  $minimumValue = old('minimum_stars', $badge->minimum_stars ?? '');
  $maxName = \App\Http\Controllers\Admin\BadgeController::MAX_NAME_LENGTH;
  $maxDescription = \App\Http\Controllers\Admin\BadgeController::MAX_DESCRIPTION_LENGTH;
@endphp

<!-- CARD 1: Informasi Lencana -->
<div class="bg-white border border-slate-100 rounded-[24px] shadow-sm p-8">
  <div class="flex items-center gap-3 mb-6">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6 text-[#10B981]">
      <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
    </svg>
    <h2 class="text-[18px] font-extrabold text-[#0F172A]">Informasi Lencana</h2>
  </div>

  <div class="flex flex-col gap-5">
    <div>
      <label for="badgeName" class="block text-[13.5px] font-bold text-[#0F172A] mb-2">
        Nama Lencana <span class="text-red-500">*</span>
      </label>
      <input type="text" id="badgeName" name="name" value="{{ $nameValue }}" maxlength="{{ $maxName }}" placeholder="Masukkan nama lencana baru..." class="w-full bg-slate-50 border border-slate-200 rounded-[12px] px-4 py-3 text-[13.5px] font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#10B981]/20 focus:border-[#10B981] focus:bg-white transition">
      <p id="nameError" class="{{ $errors->has('name') ? '' : 'hidden' }} text-[12px] font-medium text-red-500 mt-1.5">{{ $errors->first('name') }}</p>
    </div>

    <div>
      <label for="deskripsiLencana" class="block text-[13.5px] font-bold text-[#0F172A] mb-2">
        Deskripsi Lencana <span class="text-red-500">*</span>
      </label>
      <textarea id="deskripsiLencana" name="description" maxlength="{{ $maxDescription }}" rows="4" placeholder="Tuliskan deskripsi atau apresiasi yang memotivasi anak..." class="w-full bg-slate-50 border border-slate-200 rounded-[12px] px-4 py-3 text-[13.5px] font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#10B981]/20 focus:border-[#10B981] focus:bg-white transition resize-none">{{ $descriptionValue }}</textarea>
      <div class="flex items-start justify-between gap-4 mt-1.5">
        <p id="descriptionError" class="{{ $errors->has('description') ? '' : 'hidden' }} text-[12px] font-medium text-red-500">{{ $errors->first('description') }}</p>
        <span id="charCount" data-max="{{ $maxDescription }}" style="margin-left:auto" class="flex-shrink-0 text-[11.5px] font-bold text-slate-400">{{ mb_strlen($descriptionValue) }}/{{ $maxDescription }}</span>
      </div>
    </div>
  </div>
</div>

{{-- CARD 2: Pilihan Ikon Lencana (the 5 badge-level icons from App\Support\BadgeIcons, D-44) --}}
<div class="bg-white border border-slate-100 rounded-[24px] shadow-sm p-8">
  <div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-2">
      <div class="w-2 h-2 rounded-full bg-[#10B981]"></div>
      <h2 class="text-[16px] font-extrabold text-[#0F172A]">Pilihan Ikon Lencana <span class="text-red-500">*</span></h2>
    </div>
    <span class="text-[12px] font-medium text-slate-400">Pilih salah satu ikon visual untuk lencana</span>
  </div>

  <div id="iconPicker" class="bg-[#F3F6F9] rounded-[16px] py-8 px-6">
    <div class="grid grid-cols-3 sm:grid-cols-5 gap-y-10 gap-x-4 justify-items-center">
      @foreach (\App\Support\BadgeIcons::ALL as $key => $icon)
        <label class="cursor-pointer flex flex-col items-center relative group" title="{{ $icon['label'] }}">
          <input type="radio" name="icon" value="{{ $key }}" class="sr-only peer" aria-label="{{ $icon['label'] }}" @checked((string) $iconValue === (string) $key)>
          <div class="w-12 h-12 rounded-[12px] flex items-center justify-center transition-all border-2 border-transparent peer-checked:border-[#10B981]" style="background-color: {{ $icon['bg'] }}; color: {{ $icon['color'] }};">
            {!! \App\Support\BadgeIcons::svg((string) $key, 'w-6 h-6') !!}
          </div>
          <div class="absolute -bottom-6 w-3.5 h-3.5 rounded-full bg-slate-200 transition-all peer-checked:bg-[#10B981] peer-checked:scale-110 shadow-sm"></div>
        </label>
      @endforeach
    </div>
  </div>
  <p id="iconError" class="{{ $errors->has('icon') ? '' : 'hidden' }} text-[12px] font-medium text-red-500 mt-2">{{ $errors->first('icon') }}</p>
</div>

<!-- CARD 3: Bintang Minimal (only the minimum is stored; the range is worked out from the next badge) -->
<div class="bg-white border border-slate-100 rounded-[24px] shadow-sm p-8">
  <div class="flex items-center gap-3 mb-6">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6 text-[#10B981]">
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
    </svg>
    <h2 class="text-[18px] font-extrabold text-[#0F172A]">Target Bintang <span class="text-red-500">*</span></h2>
  </div>

  <div class="max-w-xs">
    <label for="badgeMinimum" class="block text-[12.5px] font-bold text-slate-500 mb-2">Bintang Minimal</label>
    <input type="number" id="badgeMinimum" name="minimum_stars" value="{{ $minimumValue }}" min="1" step="1" inputmode="numeric" placeholder="Contoh: 10" class="w-full bg-slate-50 border border-slate-200 rounded-[12px] px-4 py-3 text-[13.5px] font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#10B981]/20 focus:border-[#10B981] focus:bg-white transition">
    <p id="minimum_starsError" class="{{ $errors->has('minimum_stars') ? '' : 'hidden' }} text-[12px] font-medium text-red-500 mt-1.5">{{ $errors->first('minimum_stars') }}</p>
  </div>

  <div class="bg-emerald-50/50 border border-emerald-200 rounded-[12px] p-4 flex items-center gap-4 mt-6">
    <div class="w-7 h-7 rounded-full bg-[#10B981] text-white flex items-center justify-center flex-shrink-0">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
      </svg>
    </div>
    <p class="text-[13px] font-medium text-slate-700">
      Lencana akan diberikan kepada anak saat total bintangnya mencapai Bintang Minimal. Rentang bintang di daftar lencana dihitung otomatis, sampai sebelum lencana berikutnya.
    </p>
  </div>
</div>
