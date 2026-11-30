{{--
  A badge's icon (D-39 to D-41): pastel box + Tabler line icon from App\Support\BadgeIcons.
  Usage: <x-badge-icon :icon="$badge->icon" class="w-12 h-12 rounded-full" svg-class="w-6 h-6" />
  No icon (or an unknown one) shows the star. Colours are inline styles
  because the CSS file is prebuilt.
--}}
@props(['icon' => null, 'svgClass' => 'w-6 h-6'])
@php($set = \App\Support\BadgeIcons::get($icon))
<div {{ $attributes->merge(['class' => 'flex items-center justify-center flex-shrink-0']) }} style="background-color: {{ $set['bg'] }}; color: {{ $set['color'] }};" title="{{ $set['label'] }}">
  {!! \App\Support\BadgeIcons::svg($icon, $svgClass) !!}
</div>
