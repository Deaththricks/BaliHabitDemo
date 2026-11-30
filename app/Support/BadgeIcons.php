<?php

namespace App\Support;

/**
 * The 5 badge icons, one per badge level (D-39, D-40, D-44). `badges.icon` stores the key:
 * "benih", "tunas", "pohon", "bintang" or "pahlawan". A badge with no icon, or an
 * unknown key (also the number keys of the earlier icon sets), shows Bintang (DEFAULT).
 *
 * The drawings are Tabler Icons (outline, v3.51.0, https://tabler.io/icons): one-colour
 * line icons, tinted with each badge's colour on a pastel box. Only each path's "d"
 * was copied from the files.
 *
 * Drawn by the <x-badge-icon> component and the Lencana form's picker (svg()); the admin
 * list script gets the same set as JSON (forScript()).
 *
 * Tabler Icons licence:
 *
 *   MIT License
 *
 *   Copyright (c) 2020-2026 Paweł Kuna
 *
 *   Permission is hereby granted, free of charge, to any person obtaining a copy
 *   of this software and associated documentation files (the "Software"), to deal
 *   in the Software without restriction, including without limitation the rights
 *   to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 *   copies of the Software, and to permit persons to whom the Software is
 *   furnished to do so, subject to the following conditions:
 *
 *   The above copyright notice and this permission notice shall be included in all
 *   copies or substantial portions of the Software.
 *
 *   THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 *   IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 *   FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 *   AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 *   LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 *   OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 *   SOFTWARE.
 */
class BadgeIcons
{
    public const DEFAULT = 'bintang';

    /** Tabler's outline style: lines in the current text colour. */
    private const SVG_ATTRIBUTES = 'xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';

    /** Key => Tabler name, badge name, box colour (grey, green, blue, purple, gold), line colour, SVG paths. */
    public const ALL = [
        'benih' => ['name' => 'grain', 'label' => 'Benih Kebaikan', 'bg' => '#E2E8F0', 'color' => '#334155', 'svg' => '<path d="M3.5 9.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/><path d="M8.5 4.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/><path d="M8.5 14.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/><path d="M3.5 19.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/><path d="M13.5 9.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/><path d="M18.5 4.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/><path d="M13.5 19.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/><path d="M18.5 14.5a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>'],
        'tunas' => ['name' => 'seedling', 'label' => 'Tunas Kebaikan', 'bg' => '#A7F3D0', 'color' => '#065F46', 'svg' => '<path d="M12 10a6 6 0 0 0 -6 -6h-3v2a6 6 0 0 0 6 6h3"/><path d="M12 14a6 6 0 0 1 6 -6h3v1a6 6 0 0 1 -6 6h-3"/><path d="M12 20l0 -10"/>'],
        'pohon' => ['name' => 'tree', 'label' => 'Pohon Kebaikan', 'bg' => '#BFDBFE', 'color' => '#1E40AF', 'svg' => '<path d="M12 13l-2 -2"/><path d="M12 12l2 -2"/><path d="M12 21v-13"/><path d="M9.824 16a3 3 0 0 1 -2.743 -3.69a3 3 0 0 1 .304 -4.833a3 3 0 0 1 4.615 -3.707a3 3 0 0 1 4.614 3.707a3 3 0 0 1 .305 4.833a3 3 0 0 1 -2.919 3.695h-4l-.176 -.005"/>'],
        'bintang' => ['name' => 'star', 'label' => 'Bintang Bersinar', 'bg' => '#E9D5FF', 'color' => '#6B21A8', 'svg' => '<path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873l-6.158 -3.245"/>'],
        'pahlawan' => ['name' => 'shield-heart', 'label' => 'Pahlawan Kebaikan', 'bg' => '#FCD34D', 'color' => '#78350F', 'svg' => '<path d="M12 21a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3a12 12 0 0 0 8.5 3a12.01 12.01 0 0 1 .378 5"/><path d="M18 22l3.35 -3.284a2.143 2.143 0 0 0 .005 -3.071a2.242 2.242 0 0 0 -3.129 -.006l-.224 .22l-.223 -.22a2.242 2.242 0 0 0 -3.128 -.006a2.143 2.143 0 0 0 -.006 3.071l3.355 3.296"/>'],
    ];

    /** The icon for a stored key, falling back to the default (Bintang). */
    public static function get(?string $key): array
    {
        return self::ALL[self::key($key)];
    }

    /** The stored key if it is one of the 5, otherwise the default's key. */
    public static function key(?string $key): string
    {
        return isset(self::ALL[(string) $key]) ? (string) $key : self::DEFAULT;
    }

    /** Every key an admin can pick. */
    public static function keys(): array
    {
        return array_map('strval', array_keys(self::ALL));
    }

    /** The full <svg> of an icon, with an optional CSS class (e.g. "w-6 h-6"). */
    public static function svg(?string $key, string $class = ''): string
    {
        $classAttribute = $class === '' ? '' : 'class="'.e($class).'" ';

        return '<svg '.$classAttribute.self::SVG_ATTRIBUTES.'>'.self::get($key)['svg'].'</svg>';
    }

    /**
     * The set for page scripts: key => label, colours and the full <svg> without a class
     * (the script adds its own size class).
     *
     * @return array<string, array{label: string, bg: string, color: string, svg: string}>
     */
    public static function forScript(): array
    {
        $icons = [];
        foreach (self::ALL as $key => $icon) {
            $icons[(string) $key] = ['label' => $icon['label'], 'bg' => $icon['bg'], 'color' => $icon['color'], 'svg' => self::svg((string) $key)];
        }

        return $icons;
    }
}
