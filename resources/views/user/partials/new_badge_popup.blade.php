{{--
  "Lencana Baru!" popup (D-47, D-90): the badges this kid got but hasn't seen yet
  (App\Support\BadgePopup::take()), from a Misi save or an admin save. Shown once, on the
  kid's next Rekap Cerita or Belajar Bersama. Include it after the page's other popups so
  it shows on top. The button only closes it.
  Needs: $newBadges (name, description, icon), $child (short_name), $buttonLabel.
--}}
  @if ($newBadges->isNotEmpty())
  <x-mission-popup id="new-badge-popup" label="Lencana Baru!" role="dialog" aria-modal="true" aria-labelledby="new-badge-title">
      <x-slot:visual>
        <div class="relative w-32 h-32 flex items-center justify-center">
          <div class="absolute w-28 h-28 bg-yellow-100/80 rounded-full blur-[2px]"></div>
          @if ($newBadges->count() === 1)
            <x-badge-icon :icon="$newBadges->first()->icon" class="relative w-24 h-24 rounded-full shadow-md animasi-kedut z-10" svg-class="w-12 h-12" />
          @else
            <div class="relative flex items-center justify-center gap-2 z-10">
              @foreach ($newBadges->take(3) as $badge)
                <x-badge-icon :icon="$badge->icon" class="w-16 h-16 rounded-full shadow-md" svg-class="w-8 h-8" />
              @endforeach
            </div>
          @endif
        </div>
      </x-slot:visual>

      <h2 id="new-badge-title" class="text-[26px] font-extrabold text-[#F97316] leading-[1.15] mb-3">
        Selamat, {{ $child->short_name }}!
      </h2>
      @if ($newBadges->count() === 1)
        <p class="text-[#1F2937] text-[13px] sm:text-sm font-bold mb-2 px-1 leading-relaxed" style="text-wrap: balance">
          Kamu mendapatkan lencana baru: <span class="text-[#10B981]">{{ $newBadges->first()->name }}</span>!
        </p>
        @if ($newBadges->first()->description)
          <p class="text-slate-500 text-[12px] sm:text-[13px] font-medium mb-7 px-1 leading-relaxed" style="text-wrap: balance">{{ $newBadges->first()->description }}</p>
        @else
          <div class="mb-5"></div>
        @endif
      @else
        <p class="text-[#1F2937] text-[13px] sm:text-sm font-bold mb-3 px-1 leading-relaxed">
          Kamu mendapatkan {{ $newBadges->count() }} lencana baru!
        </p>
        <ul class="w-full mb-7 flex flex-col gap-2 text-left">
          @foreach ($newBadges as $badge)
            <li class="flex items-center gap-3 bg-slate-50 rounded-2xl px-3 py-2">
              <x-badge-icon :icon="$badge->icon" class="w-9 h-9 rounded-full" svg-class="w-5 h-5" />
              <span class="font-extrabold text-[13px] text-[#1F2937] min-w-0" style="overflow-wrap:anywhere">{{ $badge->name }}</span>
            </li>
          @endforeach
        </ul>
      @endif
      <button type="button" onclick="document.getElementById('new-badge-popup').remove()" class="w-full bg-[#10B981] text-white font-extrabold py-3.5 rounded-2xl shadow-md hover:bg-[#059669] transition text-sm sm:text-base cursor-pointer">
        {{ $buttonLabel }}
      </button>
  </x-mission-popup>
  @endif
